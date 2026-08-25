<?php
namespace App\Modules\Achievement\Repositories;

use App\Modules\Achievement\Models\Achievement;

class AchievementRepository { 

    public function all(): Achievement
    {
        return Achievement::query()->orderBy('step', 'asc')->get();
    }

    public function findAchievementByColumn(string $column, string $value): ?Achievement
    {
        return Achievement::query()->where($column, $value)->first();
    }

    public function pluckAchievementColumns(string $column): mixed
    {
        return Achievement::query()->pluck($column);
    }

    public function pluckAchievementColumnsByGroup(array $data,  string $column): mixed
    {
        return Achievement::query()->whereIn('id', $data)->orderBy('step', 'asc')->pluck($column);
    }
}