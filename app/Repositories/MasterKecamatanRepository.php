<?php

namespace App\Repositories;

use App\Models\MasterKecamatan;

class MasterKecamatanRepository extends BaseRepository
{
    protected string $model = MasterKecamatan::class;

    protected array $searchable = ['kode', 'nama'];

    public function forKabupaten(int $kabupatenId)
    {
        return MasterKecamatan::where('kabupaten_id', $kabupatenId)->orderBy('nama')->get();
    }
}
