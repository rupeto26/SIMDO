<?php

namespace App\Repositories;

use App\Models\Template;

class TemplateRepository extends BaseRepository
{
    protected string $model = Template::class;

    protected array $searchable = ['nama', 'kategori'];

    public function paginate(?string $search = null, int $perPage = 15, bool $withTrashed = false, ?bool $lockedFormat = null): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $query = $withTrashed ? Template::onlyTrashed() : Template::query();
        $query->with(['versions' => fn ($q) => $q->latest('versi')]);

        if ($lockedFormat !== null) {
            $query->where('is_locked_format', $lockedFormat);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        return $query->latest('id')->paginate($perPage)->withQueryString();
    }
}
