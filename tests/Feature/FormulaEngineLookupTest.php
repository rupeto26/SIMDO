<?php

namespace Tests\Feature;

use App\Models\MasterPegawai;
use App\Services\FormulaEngineService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormulaEngineLookupTest extends TestCase
{
    use RefreshDatabase;

    public function test_lookup_resolves_value_from_master_data(): void
    {
        MasterPegawai::create([
            'nip' => '199999999999999999',
            'nama' => 'Contoh Pegawai',
            'jabatan' => 'Kepala Seksi',
            'unit_kerja' => 'Kantor Uji Coba',
            'status_aktif' => true,
        ]);

        $result = app(FormulaEngineService::class)->evaluate(
            'LOOKUP(master_pegawai, nip, jabatan)',
            ['nip' => '199999999999999999'],
        );

        $this->assertSame('Kepala Seksi', $result);
    }

    public function test_lookup_with_unknown_datasource_fails_clearly(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage("datasource tidak dikenal 'master_tidak_ada'");

        app(FormulaEngineService::class)->evaluate(
            'LOOKUP(master_tidak_ada, nip, jabatan)',
            ['nip' => '123'],
        );
    }
}
