<?php

namespace App\Models;

use App\Enums\PlaceholderType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TemplatePlaceholder extends Model
{
    protected $fillable = [
        'template_version_id', 'nama', 'label', 'deskripsi', 'tipe', 'datasource',
        'required', 'repeatable', 'repeat_group', 'cascade_parent', 'readonly', 'default_value', 'validation_rule', 'condition', 'sort_order',
    ];

    protected $casts = [
        'tipe' => PlaceholderType::class,
        'required' => 'boolean',
        'repeatable' => 'boolean',
        'readonly' => 'boolean',
        'validation_rule' => 'array',
        'condition' => 'array',
    ];

    public function templateVersion(): BelongsTo
    {
        return $this->belongsTo(TemplateVersion::class);
    }

    public function formula(): HasOne
    {
        return $this->hasOne(TemplateFormula::class, 'placeholder_id');
    }
}
