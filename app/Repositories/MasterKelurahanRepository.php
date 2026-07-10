<?php

namespace App\Repositories;

use App\Models\MasterKelurahan;

class MasterKelurahanRepository extends BaseRepository
{
    protected string $model = MasterKelurahan::class;

    protected array $searchable = ['kode', 'nama'];

    public function forKecamatan(int $kecamatanId)
    {
        return MasterKelurahan::where('kecamatan_id', $kecamatanId)->orderBy('nama')->get();
    }
}
