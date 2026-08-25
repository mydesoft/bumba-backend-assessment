<?php

namespace App\Modules\User\Models;

use App\Modules\Achievement\Models\Achievement;
use App\Modules\Achievement\Models\AchievementHistory;
use App\Modules\Badge\Models\Badge;
use App\Modules\Badge\Models\BadgeHistory;
use App\Modules\Purchase\Models\Purchase;
use App\Traits\UuidTrait;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'badge_id'])]

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, UuidTrait;

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    public function achievements(): HasMany
    {
        return $this->hasMany(Achievement::class);
    }

    public function achievementHistory(): HasMany
    {
        return $this->hasMany(AchievementHistory::class);
    }

    public function badge(): BelongsTo
    {
        return $this->belongsTo(Badge::class);
    }

    public function badgeHistory(): HasMany
    {
        return $this->hasMany(BadgeHistory::class);
    }

}
