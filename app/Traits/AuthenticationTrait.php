<?php

namespace App\Traits;

use App\Modules\User\Models\User;


trait AuthenticationTrait
{
    public function canPerform(?string $userId): bool
    {
       return User::query()->where('id', $userId)->exists();
    }

    
}
