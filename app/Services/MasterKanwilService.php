<?php

namespace App\Services;

use App\Models\MasterKanwil;
use App\Repositories\MasterKanwilRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class MasterKanwilService
{
    public function __construct(
        private readonly MasterKanwilRepository $repository,
        private readonly AuditLogService $auditLogService,
    ) {
    }

    public function list(?string $search, bool $withTrashed = false, int $perPage = 10): LengthAwarePaginator
    {
        return $this->repository->paginate($search, $perPage, $withTrashed);
    }

    public function create(array $data, Request $request): MasterKanwil
    {
        $kanwil = $this->repository->create($data);

        $this->auditLogService->log('master_kanwil', 'create', "Menambah kanwil {$kanwil->nama}", $request->user(), $request);

        return $kanwil;
    }

    public function update(MasterKanwil $kanwil, array $data, Request $request): MasterKanwil
    {
        $this->repository->update($kanwil, $data);

        $this->auditLogService->log('master_kanwil', 'update', "Mengubah kanwil {$kanwil->nama}", $request->user(), $request);

        return $kanwil;
    }

    public function delete(MasterKanwil $kanwil, Request $request): void
    {
        $this->repository->delete($kanwil);

        $this->auditLogService->log('master_kanwil', 'delete', "Menghapus kanwil {$kanwil->nama}", $request->user(), $request);
    }

    public function restore(int $id, Request $request): MasterKanwil
    {
        $kanwil = $this->repository->restore($id);

        $this->auditLogService->log('master_kanwil', 'restore', "Memulihkan kanwil {$kanwil->nama}", $request->user(), $request);

        return $kanwil;
    }
}
