<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TemplateFormula extends Model
{
    protected $fillable = ['placeholder_id', 'formula', 'parameter'];

    protected $casts = [
        'parameter' => 'array',
    ];

    public function placeholder(): BelongsTo
    {
        return $this->belongsTo(TemplatePlaceholder::class, 'placeholder_id');
    }
}
