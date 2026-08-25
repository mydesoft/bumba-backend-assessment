<?php
namespace App\Modules\Badge\Repositories;

use App\Modules\Badge\Models\Badge;
use App\Modules\Badge\Models\BadgeHistory;
use App\Modules\User\Models\User;

class BadgeHistoryRepository { 

    public function create(Badge $badge, User $user): BadgeHistory
    {
        return BadgeHistory::create([
            'user_id' =>  $user->id,
            'badge_id' => $badge->id,
            'unlocked_at' => now(),
        ]);
    }
}