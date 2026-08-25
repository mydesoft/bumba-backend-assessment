<?php
namespace App\Modules\Achievement\Repositories;

use App\Modules\Achievement\Models\Achievement;
use App\Modules\Achievement\Models\AchievementHistory;
use App\Modules\User\Models\User;

class AchievementHistoryRepository { 

    public function create(Achievement $achievement, User $user): AchievementHistory
    {
        return AchievementHistory::create([
            'user_id' =>  $user->id,
            'achievement_id' => $achievement->id,
            'achieved_at' => now(),
        ]);
    }
}