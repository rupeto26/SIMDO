<?php

namespace App\Repositories;

use App\Models\MasterKantah;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MasterKantahRepository extends BaseRepository
{
    protected string $model = MasterKantah::class;

    protected array $searchable = ['kode', 'nama'];

    public function paginate(?string $search = null, int $perPage = 15, bool $withTrashed = false): LengthAwarePaginator
    {
        $query = $withTrashed ? MasterKantah::onlyTrashed() : MasterKantah::query();
        $query->with('kanwil');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%");
            });
        }

        return $query->latest('id')->paginate($perPage)->withQueryString();
    }
}
