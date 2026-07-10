<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterProvinsi extends Model
{
    use SoftDeletes;

    protected $table = 'master_provinsi';

    protected $fillable = ['kode', 'nama'];

    public function kabupaten(): HasMany
    {
        return $this->hasMany(MasterKabupaten::class, 'provinsi_id');
    }

    public function kanwil(): HasMany
    {
        return $this->hasMany(MasterKanwil::class, 'provinsi_id');
    }
}
