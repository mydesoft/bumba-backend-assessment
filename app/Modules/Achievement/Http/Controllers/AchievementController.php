<?php

namespace App\Modules\Achievement\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Achievement\Services\AchievementService;
use App\Traits\ResponseTrait;
use Illuminate\Http\JsonResponse;

class AchievementController extends Controller
{
    use ResponseTrait;

    public function __construct(public readonly AchievementService $achievementService)
    {
       
    }

    public function userAchievements(string $userId): JsonResponse
    {
        $achievements = $this->achievementService->userAchievements(userId: $userId);

        if (!$achievements) {
            return $this->notFound();
        }

        return $this->success(body:['achievements' => $achievements]);
    }

}
