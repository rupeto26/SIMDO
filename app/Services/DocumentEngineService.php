<?php

namespace App\Services;

use App\Enums\GeneratedDocumentStatus;
use App\Enums\PlaceholderType;
use App\Models\GeneratedDocument;
use App\Models\TemplateVersion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class DocumentEngineService
{
    public function __construct(
        private readonly FormulaEngineService $formulaEngine,
        private readonly WordEngineService $wordEngine,
        private readonly PdfEngineService $pdfEngine,
        private readonly AuditLogService $auditLogService,
    ) {
    }

    /**
     * Run the full generate pipeline: evaluate formulas, render DOCX,
     * convert to PDF, and persist History — all inside one DB transaction
     * so a failure at any step leaves no partial record.
     *
     * @param  array<string, mixed>  $values  Placeholder values from the Dynamic Form.
     */
    public function generate(TemplateVersion $version, array $values, Request $request): GeneratedDocument
    {
        $context = $this->buildRenderingContext($version, $values);

        try {
            return DB::transaction(function () use ($version, $context, $request) {
                $document = GeneratedDocument::create([
                    'template_version_id' => $version->id,
                    'nomor_dokumen' => $context['nomor_surat'] ?? (string) Str::uuid(),
                    'file_docx' => '',
                    'status' => GeneratedDocumentStatus::Processing,
                    'generated_by' => $request->user()->id,
                ]);

                $docxPath = $this->wordEngine->render($version, $context);
                $pdfPath = $this->pdfEngine->convert($docxPath);

                $document->update([
                    'file_docx' => $docxPath,
                    'file_pdf' => $pdfPath,
                    'hash_docx' => hash_file('sha256', Storage::disk('generated')->path($docxPath)),
                    'hash_pdf' => hash_file('sha256', Storage::disk('generated')->path($pdfPath)),
                    'status' => GeneratedDocumentStatus::Completed,
                    'generated_at' => now(),
                ]);

                foreach ($context as $placeholderName => $value) {
                    $document->details()->create([
                        'placeholder' => $placeholderName,
                        'value' => is_array($value) ? json_encode($value) : (string) ($value ?? ''),
                    ]);
                }

                $this->auditLogService->log(
                    'generate',
                    'generate',
                    "Generate dokumen dari template {$version->template->nama} (v{$version->versi})",
                    $request->user(),
                    $request,
                );

                return $document;
            });
        } catch (Throwable $e) {
            Log::error('Document generation failed', ['template_version_id' => $version->id, 'exception' => $e]);

            $this->auditLogService->log(
                'generate',
                'generate_failed',
                "Gagal generate dokumen dari template {$version->template->nama} (v{$version->versi}): {$e->getMessage()}",
                $request->user(),
                $request,
            );

            throw $e;
        }
    }

    /**
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    private function buildRenderingContext(TemplateVersion $version, array $values): array
    {
        $context = $values;

        foreach ($version->placeholders->sortBy('sort_order') as $placeholder) {
            if ($placeholder->tipe !== PlaceholderType::Formula) {
                continue;
            }

            $formula = $placeholder->formula?->formula;

            if ($formula === null) {
                continue;
            }

            $context[$placeholder->nama] = $this->formulaEngine->evaluate($formula, $context);
        }

        return $context;
    }
}
