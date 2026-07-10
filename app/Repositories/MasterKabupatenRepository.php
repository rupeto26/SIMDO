<?php

namespace App\Repositories;

use App\Models\MasterKabupaten;

class MasterKabupatenRepository extends BaseRepository
{
    protected string $model = MasterKabupaten::class;

    protected array $searchable = ['kode', 'nama'];

    public function forProvinsi(int $provinsiId)
    {
        return MasterKabupaten::where('provinsi_id', $provinsiId)->orderBy('nama')->get();
    }
}
