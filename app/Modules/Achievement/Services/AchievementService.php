<?php
namespace App\Modules\Achievement\Services;

use App\Modules\Achievement\Models\Achievement;
use App\Modules\Achievement\Repositories\AchievementRepository;
use App\Modules\Badge\Services\BadgeService;
use App\Modules\User\Services\UserService;
use UnexpectedValueException;

class AchievementService { 

    public function __construct(
        public AchievementRepository $achievementRepository, 
        public UserService $userService,
        public BadgeService $badgeService
    )
    {
       
    }

    public function findAchievementByColumn(int $value): Achievement
    {
        return $this->achievementRepository->findAchievementByColumn(column:'requirement', value:$value);
    }

    public function pluckAchievementColumns(): mixed
    {
        $achievementRequirements = $this->achievementRepository->pluckAchievementColumns(column:'requirement');
        return $achievementRequirements;
    }

    public function userAchievements(string $userId): ?array
    {
        $user = $this->userService->findById(userId:$userId);

        if (!$user) {
           return null;
        }

        $achievemntHistory = $user->achievementHistory->pluck('achievement_id')->toArray();
        $unlockedAchievements = $this->achievementRepository->pluckAchievementColumnsByGroup( data:$achievemntHistory, column:'name');

        $achievements = $this->achievementRepository->pluckAchievementColumns(column:'id')->toArray();
        $lockedAchievemnts = array_diff($achievements, $achievemntHistory);
        $nextAvailableAchievement = $this->achievementRepository->pluckAchievementColumnsByGroup(data:$lockedAchievemnts, column:'name')->first();

        $currentBadge = $user->badge?->name;

        $badges = $this->badgeService->pluckBadgeColumns(column:'id')->toArray();
        $badgeHistory =  $user->badgeHistory->pluck('badge_id')->toArray();
        $lockedBadges = array_diff($badges, $badgeHistory);
        $nextBadge = $this->badgeService->pluckBadgeColumnsByGroup(data:$lockedBadges, column:'name')->first();

        $nextUnlockBadge = $this->badgeService->pluckBadgeColumnsByGroup(data:$lockedBadges, column:'value')->first();
        $remainingToUnlockNextBadge = $nextUnlockBadge - count($achievemntHistory);

        return [
            'unlocked_achievements' => $unlockedAchievements,
            'next_available_achievements' => $nextAvailableAchievement,
            'current_badge' =>  $currentBadge ?? 'No badge unlock yet',
            'next_badge' => $nextBadge,
            'remaining_to_unlock_next_badge' => $remainingToUnlockNextBadge,
        ];
    }

}