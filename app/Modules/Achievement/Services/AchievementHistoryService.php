<?php
namespace App\Modules\Achievement\Services;

use App\Modules\Achievement\Models\Achievement;
use App\Modules\Achievement\Models\AchievementHistory;
use App\Modules\Achievement\Repositories\AchievementHistoryRepository;
use App\Modules\User\Models\User;


class AchievementHistoryService { 

    public function __construct(public AchievementHistoryRepository $achievementHistoryRepository)
    {
       
    }

    public function createHistory(Achievement $achievement, User $user): AchievementHistory
    {
        return $this->achievementHistoryRepository->create(achievement:$achievement, user:$user);
    }

}