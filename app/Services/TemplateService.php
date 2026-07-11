<?php

namespace App\Services;

use App\Enums\TemplateStatus;
use App\Models\Template;
use App\Repositories\TemplateRepository;
use App\Repositories\TemplateVersionRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class TemplateService
{
    public function __construct(
        private readonly TemplateRepository $templateRepository,
        private readonly TemplateVersionRepository $templateVersionRepository,
        private readonly TemplateSecurityValidationService $securityValidationService,
        private readonly PlaceholderService $placeholderService,
        private readonly AuditLogService $auditLogService,
    ) {
    }

    public function list(?string $search, bool $withTrashed = false, ?bool $lockedFormat = null, int $perPage = 10): LengthAwarePaginator
    {
        return $this->templateRepository->paginate($search, $perPage, $withTrashed, $lockedFormat);
    }

    public function delete(Template $template, Request $request): void
    {
        $this->templateRepository->delete($template);

        $this->auditLogService->log('template', 'delete', "Menghapus template {$template->nama}", $request->user(), $request);
    }

    public function restore(int $id, Request $request): Template
    {
        $template = $this->templateRepository->restore($id);

        $this->auditLogService->log('template', 'restore', "Memulihkan template {$template->nama}", $request->user(), $request);

        return $template;
    }

    public function create(array $data, UploadedFile $file, Request $request): Template
    {
        $this->securityValidationService->validate($file);

        return DB::transaction(function () use ($data, $file, $request) {
            $template = $this->templateRepository->create([
                'nama' => $data['nama'],
                'kategori' => $data['kategori'],
                'deskripsi' => $data['deskripsi'] ?? null,
                'status' => TemplateStatus::Draft,
                'is_locked_format' => $data['is_locked_format'] ?? false,
                'created_by' => $request->user()->id,
            ]);

            $path = $file->store('', 'templates');

            $version = $this->templateVersionRepository->create([
                'template_id' => $template->id,
                'versi' => 1,
                'file_docx' => $path,
                'original_filename' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'file_hash' => hash_file('sha256', $file->getRealPath()),
                'status_publish' => TemplateStatus::Draft,
                'uploaded_by' => $request->user()->id,
            ]);

            $this->placeholderService->detectAndCreate($version, $request);

            $this->auditLogService->log('template', 'upload', "Mengunggah template baru: {$template->nama}", $request->user(), $request);

            return $template;
        });
    }
}
