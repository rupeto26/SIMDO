<?php

namespace App\Services;

use App\Models\TemplateVersion;
use Illuminate\Support\Facades\Storage;

class TemplateValidationService
{
    /**
     * @return list<string> Validation errors. Empty means the version can be published.
     */
    public function validateForPublish(TemplateVersion $version): array
    {
        $errors = [];

        if (! Storage::disk('templates')->exists($version->file_docx)) {
            $errors[] = 'File DOCX template tidak ditemukan.';
        }

        $placeholders = $version->placeholders;

        if ($placeholders->isEmpty()) {
            $errors[] = 'Template belum memiliki placeholder yang dimapping.';
        }

        $duplicates = $placeholders->groupBy('nama')->filter(fn ($group) => $group->count() > 1);

        if ($duplicates->isNotEmpty()) {
            $errors[] = 'Terdapat placeholder duplikat: '.$duplicates->keys()->implode(', ');
        }

        return $errors;
    }
}
