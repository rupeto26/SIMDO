<?php

namespace App\Services;

use App\Models\MasterPegawai;
use App\Repositories\MasterPegawaiRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class MasterPegawaiService
{
    public function __construct(
        private readonly MasterPegawaiRepository $repository,
        private readonly AuditLogService $auditLogService,
    ) {
    }

    public function list(?string $search, bool $withTrashed = false, int $perPage = 10): LengthAwarePaginator
    {
        return $this->repository->paginate($search, $perPage, $withTrashed);
    }

    public function create(array $data, Request $request): MasterPegawai
    {
        $pegawai = $this->repository->create($data);

        $this->auditLogService->log('master_pegawai', 'create', "Menambah pegawai {$pegawai->nama} ({$pegawai->nip})", $request->user(), $request);

        return $pegawai;
    }

    public function update(MasterPegawai $pegawai, array $data, Request $request): MasterPegawai
    {
        $this->repository->update($pegawai, $data);

        $this->auditLogService->log('master_pegawai', 'update', "Mengubah pegawai {$pegawai->nama} ({$pegawai->nip})", $request->user(), $request);

        return $pegawai;
    }

    public function delete(MasterPegawai $pegawai, Request $request): void
    {
        $this->repository->delete($pegawai);

        $this->auditLogService->log('master_pegawai', 'delete', "Menghapus pegawai {$pegawai->nama} ({$pegawai->nip})", $request->user(), $request);
    }

    public function restore(string $nip, Request $request): MasterPegawai
    {
        $pegawai = $this->repository->restore($nip);

        $this->auditLogService->log('master_pegawai', 'restore', "Memulihkan pegawai {$pegawai->nama} ({$pegawai->nip})", $request->user(), $request);

        return $pegawai;
    }
}
