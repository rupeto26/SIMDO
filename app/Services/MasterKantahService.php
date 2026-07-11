<?php

namespace App\Services;

use App\Models\MasterKantah;
use App\Repositories\MasterKantahRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class MasterKantahService
{
    public function __construct(
        private readonly MasterKantahRepository $repository,
        private readonly AuditLogService $auditLogService,
    ) {
    }

    public function list(?string $search, bool $withTrashed = false, int $perPage = 10): LengthAwarePaginator
    {
        return $this->repository->paginate($search, $perPage, $withTrashed);
    }

    public function create(array $data, Request $request): MasterKantah
    {
        $kantah = $this->repository->create($data);

        $this->auditLogService->log('master_kantah', 'create', "Menambah kantah {$kantah->nama}", $request->user(), $request);

        return $kantah;
    }

    public function update(MasterKantah $kantah, array $data, Request $request): MasterKantah
    {
        $this->repository->update($kantah, $data);

        $this->auditLogService->log('master_kantah', 'update', "Mengubah kantah {$kantah->nama}", $request->user(), $request);

        return $kantah;
    }

    public function delete(MasterKantah $kantah, Request $request): void
    {
        $this->repository->delete($kantah);

        $this->auditLogService->log('master_kantah', 'delete', "Menghapus kantah {$kantah->nama}", $request->user(), $request);
    }

    public function restore(int $id, Request $request): MasterKantah
    {
        $kantah = $this->repository->restore($id);

        $this->auditLogService->log('master_kantah', 'restore', "Memulihkan kantah {$kantah->nama}", $request->user(), $request);

        return $kantah;
    }
}
