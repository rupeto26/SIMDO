<?php

namespace App\Services;

use App\Enums\TemplateStatus;
use App\Models\TemplateVersion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class TemplatePublishService
{
    public function __construct(
        private readonly TemplateValidationService $validationService,
        private readonly AuditLogService $auditLogService,
    ) {
    }

    public function publish(TemplateVersion $version, Request $request): TemplateVersion
    {
        $errors = $this->validationService->validateForPublish($version);

        if ($errors !== []) {
            throw new RuntimeException(implode(' ', $errors));
        }

        return DB::transaction(function () use ($version, $request) {
            // Only one Published version per template: archive the previous one.
            TemplateVersion::where('template_id', $version->template_id)
                ->where('status_publish', TemplateStatus::Published)
                ->update(['status_publish' => TemplateStatus::Archived]);

            $version->update([
                'status_publish' => TemplateStatus::Published,
                'published_at' => now(),
            ]);

            $version->template->update(['status' => TemplateStatus::Published]);

            $this->auditLogService->log(
                'template',
                'publish',
                "Mempublikasikan template {$version->template->nama} (v{$version->versi})",
                $request->user(),
                $request,
            );

            return $version;
        });
    }

    public function archive(TemplateVersion $version, Request $request): TemplateVersion
    {
        return DB::transaction(function () use ($version, $request) {
            $version->update(['status_publish' => TemplateStatus::Archived]);

            $stillPublished = TemplateVersion::where('template_id', $version->template_id)
                ->where('status_publish', TemplateStatus::Published)
                ->exists();

            if (! $stillPublished) {
                $version->template->update(['status' => TemplateStatus::Archived]);
            }

            $this->auditLogService->log(
                'template',
                'archive',
                "Mengarsipkan template {$version->template->nama} (v{$version->versi})",
                $request->user(),
                $request,
            );

            return $version;
        });
    }
}
