<?php
namespace App\Modules\User\Repositories;

use App\Modules\User\Models\User;

class UserRepository {

    public function findById(string $id): ?User
    {
        $user = User::where('id', $id)->firstOrFail();

        return $user;
    }
}