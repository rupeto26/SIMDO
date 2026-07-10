<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterKelurahan extends Model
{
    use SoftDeletes;

    protected $table = 'master_kelurahan';

    protected $fillable = ['kecamatan_id', 'kode', 'nama'];

    public function kecamatan(): BelongsTo
    {
        return $this->belongsTo(MasterKecamatan::class, 'kecamatan_id');
    }
}
