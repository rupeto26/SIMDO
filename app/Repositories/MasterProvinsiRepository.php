<?php

namespace App\Repositories;

use App\Models\MasterProvinsi;

class MasterProvinsiRepository extends BaseRepository
{
    protected string $model = MasterProvinsi::class;

    protected array $searchable = ['kode', 'nama'];
}
