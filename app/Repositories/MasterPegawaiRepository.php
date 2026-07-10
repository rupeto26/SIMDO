<?php

namespace App\Repositories;

use App\Models\MasterPegawai;

class MasterPegawaiRepository extends BaseRepository
{
    protected string $model = MasterPegawai::class;

    protected array $searchable = ['nip', 'nama', 'jabatan', 'unit_kerja'];
}
