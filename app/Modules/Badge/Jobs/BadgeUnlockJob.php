<?php

namespace App\Modules\Badge\Jobs;

use App\Modules\Badge\Events\BadgeUnlockedEvent;
use App\Modules\Badge\Services\BadgeHistoryService;
use App\Modules\Badge\Services\BadgeService;
use App\Modules\Cashback\Jobs\CashbackPaymentJob;
use App\Modules\Cashback\Models\Cashback;
use App\Modules\User\Models\User;
use App\Modules\User\Services\UserService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class BadgeUnlockJob implements ShouldQueue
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
    public function handle(BadgeService $badgeService, BadgeHistoryService $badgeHistoryService, UserService $userService): void
    {
        //get user achievements
        $achievements = $this->user->achievementHistory->count();

        $badges = $badgeService->pluckBadgeColumns(column:'value');

        //check if user has unlock new  badge
        if (in_array($achievements, $badges->toArray())) {

            $badge = $badgeService->findBadgeByColumn(value:$achievements);

            //create badge history
            $badgeHistoryService->createHistory(badge:$badge, user:$this->user);

            $userService->update(userId: $this->user->id, data:['badge_id' => $badge->id]);

            BadgeUnlockedEvent::dispatch($badge, $this->user);

            // Pay User cashback
            CashbackPaymentJob::dispatch($this->user);
        }
    }
}
