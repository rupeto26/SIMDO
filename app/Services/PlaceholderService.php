<?php

namespace App\Services;

use App\Enums\PlaceholderType;
use App\Enums\TemplateStatus;
use App\Models\TemplatePlaceholder;
use App\Models\TemplateVersion;
use App\Repositories\TemplatePlaceholderRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class PlaceholderService
{
    public function __construct(
        private readonly TemplatePlaceholderRepository $repository,
        private readonly PlaceholderDetectionService $detectionService,
        private readonly AuditLogService $auditLogService,
    ) {
    }

    /**
     * Scan the version's DOCX for {{placeholder}} patterns and create metadata
     * rows for any names not already mapped. Existing placeholders are left
     * untouched. Returns the list of newly created placeholder names.
     *
     * @return list<string>
     */
    public function detectAndCreate(TemplateVersion $version, Request $request): array
    {
        $this->ensureDraft($version);

        $detected = $this->detectionService->detect($version);
        $existing = $version->placeholders()->pluck('nama')->map(fn ($n) => strtolower($n))->all();
        $new = array_values(array_diff($detected, $existing));

        if ($new === []) {
            return [];
        }

        DB::transaction(function () use ($version, $new) {
            foreach ($new as $nama) {
                $this->repository->create([
                    'template_version_id' => $version->id,
                    'nama' => $nama,
                    'label' => Str::title(str_replace('_', ' ', $nama)),
                    'tipe' => PlaceholderType::Text,
                    'required' => false,
                    'repeatable' => false,
                    'sort_order' => $this->repository->nextSortOrder($version->id),
                ]);
            }
        });

        $this->auditLogService->log(
            'template_placeholder',
            'auto_detect',
            'Mendeteksi otomatis placeholder: '.implode(', ', $new)." pada versi {$version->id}",
            $request->user(),
            $request,
        );

        return $new;
    }

    public function create(TemplateVersion $version, array $data, Request $request): TemplatePlaceholder
    {
        $this->ensureDraft($version);

        return DB::transaction(function () use ($version, $data, $request) {
            $placeholder = $this->repository->create([
                'template_version_id' => $version->id,
                'nama' => $data['nama'],
                'label' => $data['label'],
                'deskripsi' => $data['deskripsi'] ?? null,
                'tipe' => $data['tipe'],
                'datasource' => $data['datasource'] ?? null,
                'required' => $data['required'] ?? false,
                'repeatable' => $data['repeatable'] ?? false,
                'repeat_group' => $data['repeat_group'] ?? null,
                'cascade_parent' => $data['cascade_parent'] ?? null,
                'readonly' => $data['readonly'] ?? false,
                'default_value' => $data['default_value'] ?? null,
                'sort_order' => $this->repository->nextSortOrder($version->id),
            ]);

            if (! empty($data['formula'])) {
                $placeholder->formula()->create(['formula' => $data['formula']]);
            }

            $this->auditLogService->log('template_placeholder', 'create', "Menambah placeholder {$placeholder->nama} pada template versi {$version->id}", $request->user(), $request);

            return $placeholder;
        });
    }

    public function update(TemplatePlaceholder $placeholder, array $data, Request $request): TemplatePlaceholder
    {
        $this->ensureDraft($placeholder->templateVersion);

        return DB::transaction(function () use ($placeholder, $data, $request) {
            $placeholder->update([
                'nama' => $data['nama'],
                'label' => $data['label'],
                'deskripsi' => $data['deskripsi'] ?? null,
                'tipe' => $data['tipe'],
                'datasource' => $data['datasource'] ?? null,
                'required' => $data['required'] ?? false,
                'repeatable' => $data['repeatable'] ?? false,
                'repeat_group' => $data['repeat_group'] ?? null,
                'cascade_parent' => $data['cascade_parent'] ?? null,
                'readonly' => $data['readonly'] ?? false,
                'default_value' => $data['default_value'] ?? null,
            ]);

            if (! empty($data['formula'])) {
                $placeholder->formula()->updateOrCreate([], ['formula' => $data['formula']]);
            } else {
                $placeholder->formula()->delete();
            }

            $this->auditLogService->log('template_placeholder', 'update', "Mengubah placeholder {$placeholder->nama}", $request->user(), $request);

            return $placeholder;
        });
    }

    public function delete(TemplatePlaceholder $placeholder, Request $request): void
    {
        $this->ensureDraft($placeholder->templateVersion);

        $this->repository->delete($placeholder);

        $this->auditLogService->log('template_placeholder', 'delete', "Menghapus placeholder {$placeholder->nama}", $request->user(), $request);
    }

    private function ensureDraft(TemplateVersion $version): void
    {
        if ($version->status_publish !== TemplateStatus::Draft) {
            throw new RuntimeException('Placeholder hanya dapat diubah pada versi Draft. Buat versi baru untuk mengubah template yang sudah Published/Archived.');
        }
    }
}
