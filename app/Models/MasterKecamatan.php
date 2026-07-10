<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterKecamatan extends Model
{
    use SoftDeletes;

    protected $table = 'master_kecamatan';

    protected $fillable = ['kabupaten_id', 'kode', 'nama'];

    public function kabupaten(): BelongsTo
    {
        return $this->belongsTo(MasterKabupaten::class, 'kabupaten_id');
    }

    public function kelurahan(): HasMany
    {
        return $this->hasMany(MasterKelurahan::class, 'kecamatan_id');
    }
}
