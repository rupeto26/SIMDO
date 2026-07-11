<?php

namespace App\Services;

use App\Enums\DocumentToolType;
use App\Http\Requests\DocumentTool\ProcessDocumentToolRequest;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipArchive;

class DocumentToolService
{
    public function __construct(
        private readonly PdfManipulationService $pdfService,
        private readonly DocumentConversionService $conversionService,
        private readonly AuditLogService $auditLogService,
    ) {
    }

    /**
     * @return array{path: string, name: string}
     */
    public function process(DocumentToolType $tool, ProcessDocumentToolRequest $request, ?User $user): array
    {
        $disk = Storage::disk('document-tools');
        $workDir = 'work-'.Str::uuid()->toString();
        $disk->makeDirectory($workDir);
        $absoluteWorkDir = $disk->path($workDir);

        try {
            $result = match ($tool) {
                DocumentToolType::Merge => $this->handleMerge($request, $absoluteWorkDir),
                DocumentToolType::Split => $this->handleSplit($request, $absoluteWorkDir),
                DocumentToolType::Rotate => $this->handleRotate($request, $absoluteWorkDir),
                DocumentToolType::Compress => $this->handleCompress($request, $absoluteWorkDir),
                DocumentToolType::WordToPdf => $this->handleWordToPdf($request, $absoluteWorkDir),
                DocumentToolType::PdfToWord => $this->handlePdfToWord($request, $absoluteWorkDir),
                DocumentToolType::PdfToExcel => $this->handlePdfToExcel($request, $absoluteWorkDir),
            };

            $this->auditLogService->log('document-tools', $tool->value, "Menjalankan alat {$tool->label()}", $user, $request);

            return $result;
        } finally {
            $disk->deleteDirectory($workDir);
        }
    }

    private function handleMerge(ProcessDocumentToolRequest $request, string $workDir): array
    {
        $sourcePaths = array_map(
            fn ($file) => $file->getRealPath(),
            $request->file('files'),
        );

        $outputPath = $workDir.DIRECTORY_SEPARATOR.'gabungan.pdf';
        $this->pdfService->merge($sourcePaths, $outputPath);

        return $this->outsideWorkDir($outputPath, 'gabungan.pdf');
    }

    private function handleSplit(ProcessDocumentToolRequest $request, string $workDir): array
    {
        $sourcePath = $request->file('file')->getRealPath();
        $splitDir = $workDir.DIRECTORY_SEPARATOR.'split';
        mkdir($splitDir, 0777, true);

        $pages = $this->pdfService->split($sourcePath, $splitDir);

        $zipPath = $workDir.DIRECTORY_SEPARATOR.'halaman.zip';
        $zip = new ZipArchive();
        $zip->open($zipPath, ZipArchive::CREATE);
        foreach ($pages as $page) {
            $zip->addFile($page, basename($page));
        }
        $zip->close();

        return $this->outsideWorkDir($zipPath, 'halaman-terpisah.zip');
    }

    private function handleRotate(ProcessDocumentToolRequest $request, string $workDir): array
    {
        $sourcePath = $request->file('file')->getRealPath();
        $outputPath = $workDir.DIRECTORY_SEPARATOR.'terputar.pdf';

        $this->pdfService->rotate($sourcePath, $outputPath, (int) $request->input('degrees'));

        return $this->outsideWorkDir($outputPath, 'terputar.pdf');
    }

    private function handleCompress(ProcessDocumentToolRequest $request, string $workDir): array
    {
        $sourcePath = $request->file('file')->getRealPath();
        $outputPath = $workDir.DIRECTORY_SEPARATOR.'terkompres.pdf';

        $this->pdfService->compress($sourcePath, $outputPath, $request->input('level', 'maksimal'));

        return $this->outsideWorkDir($outputPath, 'terkompres.pdf');
    }

    private function handleWordToPdf(ProcessDocumentToolRequest $request, string $workDir): array
    {
        $sourcePath = $request->file('file')->getRealPath();
        $outputPath = $workDir.DIRECTORY_SEPARATOR.'hasil.pdf';

        $this->conversionService->wordToPdf($sourcePath, $outputPath);

        return $this->outsideWorkDir($outputPath, $this->baseName($request, 'pdf'));
    }

    private function handlePdfToWord(ProcessDocumentToolRequest $request, string $workDir): array
    {
        $sourcePath = $request->file('file')->getRealPath();
        $outputPath = $workDir.DIRECTORY_SEPARATOR.'hasil.docx';

        $this->conversionService->pdfToWord($sourcePath, $outputPath);

        return $this->outsideWorkDir($outputPath, $this->baseName($request, 'docx'));
    }

    private function handlePdfToExcel(ProcessDocumentToolRequest $request, string $workDir): array
    {
        $sourcePath = $request->file('file')->getRealPath();
        $outputPath = $workDir.DIRECTORY_SEPARATOR.'hasil.xlsx';

        $this->conversionService->pdfToExcel($sourcePath, $outputPath);

        return $this->outsideWorkDir($outputPath, $this->baseName($request, 'xlsx'));
    }

    private function baseName(ProcessDocumentToolRequest $request, string $extension): string
    {
        $original = pathinfo($request->file('file')->getClientOriginalName(), PATHINFO_FILENAME);
        $slug = Str::slug($original);

        return ($slug !== '' ? $slug : 'dokumen').'.'.$extension;
    }

    /**
     * Copies the result out of the work directory (which is deleted right
     * after this method returns) into a location that survives long enough
     * for the response to stream it, then hands back its path.
     */
    private function outsideWorkDir(string $path, string $downloadName): array
    {
        $disk = Storage::disk('document-tools');
        $finalRelative = 'output-'.Str::uuid()->toString().'-'.basename($path);
        $disk->put($finalRelative, file_get_contents($path));

        return ['path' => $disk->path($finalRelative), 'name' => $downloadName];
    }
}
