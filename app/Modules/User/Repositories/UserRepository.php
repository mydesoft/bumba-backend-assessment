<?php
namespace App\Modules\User\Repositories;

use App\Modules\User\Models\User;

class UserRepository {

    public function findById(string $id): ?User
    {
        $user = User::where('id', $id)->first();

        return $user;
    }

    public function update(User $user, array $data): User
    {
        $user->update($data);

        return $user->refresh();
    }
}