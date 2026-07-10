<?php

namespace Database\Seeders;

use App\Models\MasterKabupaten;
use App\Models\MasterKecamatan;
use App\Models\MasterKelurahan;
use App\Models\MasterProvinsi;
use Illuminate\Database\Seeder;

class WilayahSeeder extends Seeder
{
    /**
     * A handful of provinces are officially long-form names in the
     * Kemendagri dataset but are almost universally known (and referred to
     * in official BPN correspondence) by their short form.
     */
    private const PROVINSI_NAMA_OVERRIDE = [
        '31' => 'DKI Jakarta',
        '34' => 'DI Yogyakarta',
    ];

    /**
     * Old ad-hoc sample kode used before the full Kemendagri dataset was
     * imported -- these no longer match any real kabupaten/kecamatan and
     * are removed once superseded by the real data below.
     */
    private const OLD_SAMPLE_KABUPATEN_KODE = ['3171', '3273', '3578'];

    private const OLD_SAMPLE_KECAMATAN_KODE = ['317401', '317402', '327301', '327302', '357801', '357802'];

    /**
     * Old illustrative kelurahan sample used a synthetic kode format
     * (kecamatan kode with dots stripped + a 4-digit index, e.g.
     * "3174070001") that doesn't match the real dataset's dotted kode
     * format (e.g. "31.74.07.1001") -- so upsert() can't detect and
     * overwrite them by kode, and they'd otherwise linger as duplicates.
     */
    private const OLD_SAMPLE_KELURAHAN_KODE = [
        '3174070001', '3174070002', '3174070003',
        '3273090001', '3273090002', '3273090003',
        '3578070001', '3578070002', '3578070003',
    ];

    /**
     * Full provinsi + kabupaten/kota + kecamatan + kelurahan/desa list per
     * Kepmendagri No 300.2.2-2138 Tahun 2025 (38 provinces, 514
     * kabupaten/kota, 7.285 kecamatan, 83.762 kelurahan/desa). Kecamatan and
     * kelurahan are bulk-upserted (not one updateOrCreate() per row) since
     * the kelurahan level alone is ~84k rows -- a per-row round trip would
     * make this seeder impractically slow.
     */
    public function run(): void
    {
        $data = require __DIR__.'/data/wilayah_provinsi_kabupaten.php';
        $kecamatanData = require __DIR__.'/data/wilayah_kecamatan.php';
        $kelurahanData = require __DIR__.'/data/wilayah_kelurahan.php';
        $now = now();

        $kabupatenIdByKode = [];
        foreach ($data as $provinsiKode => $provinsiData) {
            $provinsi = MasterProvinsi::updateOrCreate(
                ['kode' => $provinsiKode],
                ['nama' => self::PROVINSI_NAMA_OVERRIDE[$provinsiKode] ?? $provinsiData['nama']],
            );

            foreach ($provinsiData['kabupaten'] as $kabupatenKode => $kabupatenNama) {
                $kabupaten = MasterKabupaten::updateOrCreate(
                    ['provinsi_id' => $provinsi->id, 'kode' => $kabupatenKode],
                    ['nama' => $kabupatenNama],
                );
                $kabupatenIdByKode[$kabupatenKode] = $kabupaten->id;
            }
        }

        $kecamatanRows = [];
        foreach ($kecamatanData as $kabupatenKode => $rows) {
            $kabupatenId = $kabupatenIdByKode[$kabupatenKode] ?? null;
            if (! $kabupatenId) {
                continue;
            }

            foreach ($rows as $kecamatanKode => $kecamatanNama) {
                $kecamatanRows[] = [
                    'kabupaten_id' => $kabupatenId,
                    'kode' => $kecamatanKode,
                    'nama' => $kecamatanNama,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }
        foreach (array_chunk($kecamatanRows, 1000) as $chunk) {
            MasterKecamatan::upsert($chunk, ['kabupaten_id', 'kode'], ['nama', 'updated_at']);
        }

        $kecamatanIdByKode = MasterKecamatan::pluck('id', 'kode');

        $kelurahanRows = [];
        foreach ($kelurahanData as $kecamatanKode => $rows) {
            $kecamatanId = $kecamatanIdByKode[$kecamatanKode] ?? null;
            if (! $kecamatanId) {
                continue;
            }

            foreach ($rows as $kelurahanKode => $kelurahanNama) {
                $kelurahanRows[] = [
                    'kecamatan_id' => $kecamatanId,
                    'kode' => $kelurahanKode,
                    'nama' => $kelurahanNama,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }
        foreach (array_chunk($kelurahanRows, 1000) as $chunk) {
            MasterKelurahan::upsert($chunk, ['kecamatan_id', 'kode'], ['nama', 'updated_at']);
        }

        $this->removeOldSampleData();
    }

    /**
     * Delete the fake-kode kabupaten/kecamatan rows used before the real
     * dataset was imported. Their children cascade-delete with them, since
     * the real rows (matched by official kode above) already have their
     * own freshly-seeded kecamatan/kelurahan sample.
     */
    private function removeOldSampleData(): void
    {
        MasterKelurahan::whereIn('kode', self::OLD_SAMPLE_KELURAHAN_KODE)->get()
            ->each(fn (MasterKelurahan $kelurahan) => $kelurahan->forceDelete());

        MasterKecamatan::whereIn('kode', self::OLD_SAMPLE_KECAMATAN_KODE)->get()
            ->each(fn (MasterKecamatan $kecamatan) => $kecamatan->forceDelete());

        MasterKabupaten::whereIn('kode', self::OLD_SAMPLE_KABUPATEN_KODE)->get()
            ->each(fn (MasterKabupaten $kabupaten) => $kabupaten->forceDelete());
    }
}
