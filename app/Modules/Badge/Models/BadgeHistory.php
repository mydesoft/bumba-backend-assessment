<?php

namespace App\Models;

use App\Traits\UuidTrait;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'badge_id', 'unlocked_at'])]

class BadgeHistory extends Model
{
    use UuidTrait;
}
