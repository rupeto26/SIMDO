<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterPegawai extends Model
{
    use SoftDeletes;

    protected $table = 'master_pegawai';

    protected $primaryKey = 'nip';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = ['nip', 'nama', 'jabatan', 'unit_kerja', 'status_aktif'];

    protected $casts = [
        'status_aktif' => 'boolean',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status_aktif', true);
    }
}
