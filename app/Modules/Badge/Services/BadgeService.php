<?php
namespace App\Modules\Badge\Services;

use App\Modules\Badge\Repositories\BadgeRepository;

class BadgeService {

    public function __construct(public BadgeRepository $badgeRepository)
    {
        
    }

    public function pluckBadgeColumns(string $column): mixed
    {
        $achievementRequirements = $this->badgeRepository->pluckBadgeColumns(column:$column);
        return $achievementRequirements;
    }

    public function pluckBadgeColumnsByGroup(array $data, string $column) : mixed
    {
        return $this->badgeRepository->pluckBadgeColumnsByGroup( data:$data, column:$column);

    }
}