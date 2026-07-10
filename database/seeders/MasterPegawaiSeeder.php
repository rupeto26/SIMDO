<?php

namespace Database\Seeders;

use App\Models\MasterPegawai;
use Illuminate\Database\Seeder;

class MasterPegawaiSeeder extends Seeder
{
    public function run(): void
    {
        $pegawai = [
            ['nip' => '198001012005011001', 'nama' => 'Budi Santoso', 'jabatan' => 'Kepala Kantor', 'unit_kerja' => 'Kantor Pertanahan Kota Jakarta Selatan'],
            ['nip' => '198203152006042002', 'nama' => 'Siti Aminah', 'jabatan' => 'Kepala Seksi', 'unit_kerja' => 'Kantor Pertanahan Kota Bandung'],
            ['nip' => '198507202008011003', 'nama' => 'Agus Wijaya', 'jabatan' => 'Staf', 'unit_kerja' => 'Kantor Pertanahan Kota Surabaya'],
        ];

        foreach ($pegawai as $data) {
            MasterPegawai::updateOrCreate(
                ['nip' => $data['nip']],
                [...$data, 'status_aktif' => true],
            );
        }
    }
}
