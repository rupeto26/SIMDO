<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterKanwil extends Model
{
    use SoftDeletes;

    protected $table = 'master_kanwil';

    protected $fillable = ['provinsi_id', 'kode', 'nama'];

    public function provinsi(): BelongsTo
    {
        return $this->belongsTo(MasterProvinsi::class, 'provinsi_id');
    }

    public function kantah(): HasMany
    {
        return $this->hasMany(MasterKantah::class, 'kanwil_id');
    }
}
