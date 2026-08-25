<?php
namespace App\Modules\Badge\Repositories;

use App\Modules\Badge\Models\Badge;

class BadgeRepository {

    public function all(): mixed
    {
        return Badge::query()->orderBy('step', 'asc')->get();
    }

    public function findBadgeByColumn(string $column, string $value): ?Badge
    {
        return Badge::query()->where($column, $value)->first();
    }

    public function pluckBadgeColumns(string $column): mixed
    {
        return Badge::query()->pluck($column);
    }

    public function pluckBadgeColumnsByGroup(array $data,  string $column): mixed
    {
        return Badge::query()->whereIn('id', $data)->orderBy('step', 'asc')->pluck($column);
    }

}