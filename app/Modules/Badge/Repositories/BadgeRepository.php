<?php
namespace App\Modules\Badge\Repositories;

use App\Modules\Badge\Models\Badge;

class BadgeRepository {

    public function pluckBadgeColumns(string $column)
    {
        return Badge::query()->pluck($column);
    }

    public function pluckBadgeColumnsByGroup(array $data,  string $column): mixed
    {
        return Badge::query()->whereIn('id', $data)->orderBy('step', 'asc')->pluck($column);
    }

}