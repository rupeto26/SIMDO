<?php

namespace App\Models;

use App\Enums\TemplateStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Template extends Model
{
    use SoftDeletes;

    protected $fillable = ['nama', 'kategori', 'deskripsi', 'status', 'is_locked_format', 'created_by'];

    protected $casts = [
        'status' => TemplateStatus::class,
        'is_locked_format' => 'boolean',
    ];

    public function versions(): HasMany
    {
        return $this->hasMany(TemplateVersion::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function publishedVersion(): ?TemplateVersion
    {
        return $this->versions()->where('status_publish', TemplateStatus::Published)->first();
    }
}
