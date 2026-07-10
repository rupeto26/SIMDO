<?php

namespace App\Repositories;

use App\Models\TemplatePlaceholder;

class TemplatePlaceholderRepository extends BaseRepository
{
    protected string $model = TemplatePlaceholder::class;

    public function nextSortOrder(int $templateVersionId): int
    {
        return (TemplatePlaceholder::where('template_version_id', $templateVersionId)->max('sort_order') ?? 0) + 1;
    }
}
