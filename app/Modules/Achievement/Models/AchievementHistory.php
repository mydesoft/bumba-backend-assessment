<?php

namespace App\Modules\Achievement\Models;

use App\Traits\UuidTrait;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'achievement_id', 'achieved_at'])]

class AchievementHistory extends Model
{
    use UuidTrait;

}
