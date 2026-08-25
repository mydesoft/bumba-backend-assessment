<?php
namespace App\Modules\Badge\Services;

use App\Modules\Badge\Models\Badge;
use App\Modules\Badge\Models\BadgeHistory;
use App\Modules\Badge\Repositories\BadgeHistoryRepository;
use App\Modules\User\Models\User;


class BadgeHistoryService { 

    public function __construct(public BadgeHistoryRepository $badgeHistoryRepository)
    {
       
    }

    public function createHistory(Badge $badge, User $user): BadgeHistory
    {
        return $this->badgeHistoryRepository->create(badge:$badge, user:$user);
    }

}