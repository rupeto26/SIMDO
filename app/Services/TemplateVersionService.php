<?php

namespace App\Services;

use App\Enums\TemplateStatus;
use App\Models\Template;
use App\Models\TemplateVersion;
use App\Repositories\TemplateVersionRepository;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class TemplateVersionService
{
    public function __construct(
        private readonly TemplateVersionRepository $repository,
        private readonly TemplateSecurityValidationService $securityValidationService,
        private readonly PlaceholderService $placeholderService,
        private readonly AuditLogService $auditLogService,
    ) {
    }

    public function createNewVersion(Template $template, UploadedFile $file, Request $request): TemplateVersion
    {
        $this->securityValidationService->validate($file);

        return DB::transaction(function () use ($template, $file, $request) {
            $path = $file->store('', 'templates');

            $version = $this->repository->create([
                'template_id' => $template->id,
                'versi' => $this->repository->nextVersionNumber($template->id),
                'file_docx' => $path,
                'original_filename' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'file_hash' => hash_file('sha256', $file->getRealPath()),
                'status_publish' => TemplateStatus::Draft,
                'uploaded_by' => $request->user()->id,
            ]);

            $this->placeholderService->detectAndCreate($version, $request);

            $this->auditLogService->log('template', 'upload_version', "Mengunggah versi baru template {$template->nama} (v{$version->versi})", $request->user(), $request);

            return $version;
        });
    }
}
