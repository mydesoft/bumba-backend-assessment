<?php

namespace App\Modules\Purchase\Jobs;

use App\Modules\Achievement\Events\AchievementUnlockedEvent;
use App\Modules\Achievement\Services\AchievementHistoryService;
use App\Modules\Achievement\Services\AchievementService;
use App\Modules\User\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class UserPurchaseJob
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public User $user)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(AchievementService $achievementService, AchievementHistoryService $achievementHistoryService): void
    {
        //get user number of purchase
        $purchases = $this->user->purchases->count();

        $achievementRequirements = $achievementService->pluckAchievementColumns();

        //check if user has unlock new  achievement
        if (in_array($purchases, $achievementRequirements->toArray())) {

            $achievement = $achievementService->findAchievementByColumn(value:$purchases);

            //create achievement history
            $achievementHistoryService->createHistory(achievement:$achievement, user:$this->user);

            AchievementUnlockedEvent::dispatch($achievement, $this->user);
        }
    }
}
