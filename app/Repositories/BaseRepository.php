<?php

namespace App\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository
{
    /** @var class-string<Model> */
    protected string $model;

    /** @var list<string> Columns matched with LIKE when a search term is given. */
    protected array $searchable = [];

    protected function query(): Builder
    {
        return $this->model::query();
    }

    public function paginate(?string $search = null, int $perPage = 15, bool $withTrashed = false): LengthAwarePaginator
    {
        $query = $this->query();

        if ($withTrashed) {
            $query->onlyTrashed();
        }

        if ($search !== null && $search !== '' && $this->searchable !== []) {
            $query->where(function (Builder $q) use ($search) {
                foreach ($this->searchable as $column) {
                    $q->orWhere($column, 'like', "%{$search}%");
                }
            });
        }

        return $query->latest('created_at')->paginate($perPage)->withQueryString();
    }

    public function findOrFail(int|string $id): Model
    {
        return $this->query()->findOrFail($id);
    }

    public function create(array $data): Model
    {
        return $this->model::create($data);
    }

    public function update(Model $model, array $data): Model
    {
        $model->update($data);

        return $model;
    }

    public function delete(Model $model): bool
    {
        return (bool) $model->delete();
    }

    public function restore(int|string $id): Model
    {
        $model = $this->model::onlyTrashed()->findOrFail($id);
        $model->restore();

        return $model;
    }
}
