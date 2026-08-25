<?php
namespace App\Modules\Badge\Services;

use App\Modules\Badge\Models\Badge;
use App\Modules\Badge\Repositories\BadgeRepository;

class BadgeService {

    public function __construct(public BadgeRepository $badgeRepository)
    {
        
    }

    public function badges(): mixed
    {
        return $this->badgeRepository->all();
    }

    public function findBadgeByColumn(int $value): Badge
    {
        return $this->badgeRepository->findBadgeByColumn(column:'value', value:$value);
    }

    public function pluckBadgeColumns(string $column): mixed
    {
        $badges = $this->badgeRepository->pluckBadgeColumns(column:$column);
        return $badges;
    }

    public function pluckBadgeColumnsByGroup(array $data, string $column) : mixed
    {
        return $this->badgeRepository->pluckBadgeColumnsByGroup( data:$data, column:$column);

    }
}