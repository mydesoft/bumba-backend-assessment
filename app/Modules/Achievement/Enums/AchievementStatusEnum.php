<?php
namespace App\Modules\Achievement\Enums;

enum AchievementStatusEnum: string{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
}