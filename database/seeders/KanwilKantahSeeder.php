<?php

namespace Database\Seeders;

use App\Models\MasterKabupaten;
use App\Models\MasterKantah;
use App\Models\MasterKanwil;
use App\Models\MasterProvinsi;
use Illuminate\Database\Seeder;

class KanwilKantahSeeder extends Seeder
{
    /**
     * Old ad-hoc sample kode used before the full ATR/BPN office structure
     * was seeded from the real wilayah data. The Kanwil rows are matched
     * (and reused in place) by provinsi_id above, so their kode gets
     * overwritten rather than the row being replaced -- meaning these old
     * Kantah children never cascade-delete via a Kanwil deletion and must
     * be removed explicitly.
     */
    private const OLD_SAMPLE_KANWIL_KODE = ['KANWIL-DKI', 'KANWIL-JABAR', 'KANWIL-JATIM'];

    private const OLD_SAMPLE_KANTAH_KODE = ['KANTAH-JAKSEL', 'KANTAH-BANDUNG', 'KANTAH-SURABAYA'];

    /**
     * One Kantor Wilayah (Kanwil) per province and one Kantor Pertanahan
     * (Kantah) per kabupaten/kota, mirroring the real ATR/BPN regional
     * office structure. Runs after WilayahSeeder, which must have already
     * populated master_provinsi and master_kabupaten.
     */
    public function run(): void
    {
        MasterProvinsi::all()->each(function (MasterProvinsi $provinsi) {
            $kanwil = MasterKanwil::updateOrCreate(
                ['provinsi_id' => $provinsi->id],
                ['kode' => 'KANWIL-'.$provinsi->kode, 'nama' => 'Kanwil BPN Provinsi '.$provinsi->nama],
            );

            MasterKabupaten::where('provinsi_id', $provinsi->id)->get()->each(
                fn (MasterKabupaten $kabupaten) => MasterKantah::updateOrCreate(
                    ['kanwil_id' => $kanwil->id, 'kode' => 'KANTAH-'.$kabupaten->kode],
                    ['kabupaten_id' => $kabupaten->id, 'nama' => 'Kantor Pertanahan '.$kabupaten->nama],
                )
            );
        });

        MasterKantah::whereIn('kode', self::OLD_SAMPLE_KANTAH_KODE)->get()
            ->each(fn (MasterKantah $kantah) => $kantah->forceDelete());

        MasterKanwil::whereIn('kode', self::OLD_SAMPLE_KANWIL_KODE)->get()
            ->each(fn (MasterKanwil $kanwil) => $kanwil->forceDelete());
    }
}
