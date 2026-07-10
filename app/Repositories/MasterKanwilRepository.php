<?php

namespace App\Repositories;

use App\Models\MasterKanwil;

class MasterKanwilRepository extends BaseRepository
{
    protected string $model = MasterKanwil::class;

    protected array $searchable = ['kode', 'nama'];

    public function paginate(?string $search = null, int $perPage = 15, bool $withTrashed = false): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $query = $withTrashed ? MasterKanwil::onlyTrashed() : MasterKanwil::query();
        $query->with('provinsi');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%");
            });
        }

        return $query->latest('id')->paginate($perPage)->withQueryString();
    }
}
