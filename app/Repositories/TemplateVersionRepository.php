<?php

namespace App\Repositories;

use App\Models\TemplateVersion;

class TemplateVersionRepository extends BaseRepository
{
    protected string $model = TemplateVersion::class;

    public function nextVersionNumber(int $templateId): int
    {
        return (TemplateVersion::withTrashed()->where('template_id', $templateId)->max('versi') ?? 0) + 1;
    }

    public function publishedVersion(int $templateId): ?TemplateVersion
    {
        return TemplateVersion::where('template_id', $templateId)
            ->where('status_publish', 'published')
            ->first();
    }
}
