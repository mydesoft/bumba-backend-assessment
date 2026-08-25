<?php

use App\Modules\Achievement\Http\Controllers\AchievementController;
use Illuminate\Support\Facades\Route;

Route::get('user/{user}/achievements', [AchievementController::class, 'userAchievements']);
