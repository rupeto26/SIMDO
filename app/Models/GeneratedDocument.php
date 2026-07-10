<?php

namespace App\Models;

use App\Enums\GeneratedDocumentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class GeneratedDocument extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'template_version_id', 'nomor_dokumen', 'file_docx', 'file_pdf',
        'hash_docx', 'hash_pdf', 'status', 'failure_reason', 'generated_by', 'generated_at',
    ];

    protected $casts = [
        'status' => GeneratedDocumentStatus::class,
        'generated_at' => 'datetime',
    ];

    public function templateVersion(): BelongsTo
    {
        return $this->belongsTo(TemplateVersion::class);
    }

    public function generator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    public function details(): HasMany
    {
        return $this->hasMany(GeneratedDocumentDetail::class);
    }
}
