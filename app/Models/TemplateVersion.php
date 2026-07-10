<?php

namespace App\Models;

use App\Enums\TemplateStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TemplateVersion extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'template_id', 'versi', 'file_docx', 'original_filename', 'file_size',
        'file_hash', 'status_publish', 'uploaded_by', 'published_at',
    ];

    protected $casts = [
        'status_publish' => TemplateStatus::class,
        'published_at' => 'datetime',
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function placeholders(): HasMany
    {
        return $this->hasMany(TemplatePlaceholder::class)->orderBy('sort_order');
    }

    public function generatedDocuments(): HasMany
    {
        return $this->hasMany(GeneratedDocument::class);
    }
}
