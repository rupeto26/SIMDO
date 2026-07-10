<?php

namespace App\Services;

use App\Models\MasterKabupaten;
use App\Models\MasterKecamatan;
use App\Models\MasterKelurahan;
use App\Models\MasterProvinsi;
use App\Repositories\MasterKabupatenRepository;
use App\Repositories\MasterKecamatanRepository;
use App\Repositories\MasterKelurahanRepository;
use App\Repositories\MasterProvinsiRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class MasterWilayahService
{
    public function __construct(
        private readonly MasterProvinsiRepository $provinsiRepository,
        private readonly MasterKabupatenRepository $kabupatenRepository,
        private readonly MasterKecamatanRepository $kecamatanRepository,
        private readonly MasterKelurahanRepository $kelurahanRepository,
        private readonly AuditLogService $auditLogService,
    ) {
    }

    public function listProvinsi(?string $search): LengthAwarePaginator
    {
        return $this->provinsiRepository->paginate($search, 15);
    }

    public function kabupatenForProvinsi(int $provinsiId): Collection
    {
        return $this->kabupatenRepository->forProvinsi($provinsiId);
    }

    public function kecamatanForKabupaten(int $kabupatenId): Collection
    {
        return $this->kecamatanRepository->forKabupaten($kabupatenId);
    }

    public function kelurahanForKecamatan(int $kecamatanId): Collection
    {
        return $this->kelurahanRepository->forKecamatan($kecamatanId);
    }

    public function createProvinsi(array $data, Request $request): MasterProvinsi
    {
        $provinsi = $this->provinsiRepository->create($data);
        $this->auditLogService->log('master_wilayah', 'create', "Menambah provinsi {$provinsi->nama}", $request->user(), $request);

        return $provinsi;
    }

    public function createKabupaten(array $data, Request $request): MasterKabupaten
    {
        $kabupaten = $this->kabupatenRepository->create($data);
        $this->auditLogService->log('master_wilayah', 'create', "Menambah kabupaten/kota {$kabupaten->nama}", $request->user(), $request);

        return $kabupaten;
    }

    public function createKecamatan(array $data, Request $request): MasterKecamatan
    {
        $kecamatan = $this->kecamatanRepository->create($data);
        $this->auditLogService->log('master_wilayah', 'create', "Menambah kecamatan {$kecamatan->nama}", $request->user(), $request);

        return $kecamatan;
    }

    public function createKelurahan(array $data, Request $request): MasterKelurahan
    {
        $kelurahan = $this->kelurahanRepository->create($data);
        $this->auditLogService->log('master_wilayah', 'create', "Menambah kelurahan/desa {$kelurahan->nama}", $request->user(), $request);

        return $kelurahan;
    }
}
