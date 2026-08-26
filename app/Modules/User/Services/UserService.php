<?php
namespace App\Modules\User\Services;

use App\Modules\User\Models\User;
use App\Modules\User\Repositories\UserRepository;

class UserService {

    public function __construct(public UserRepository $userRepository)
    {
        
    }

    public function findById(string $userId): ?User
    {
        return $this->userRepository->findById(id:$userId);
    }

    public function findByIdAndLockForUpdate(string $userId): ?User
    {
        return $this->userRepository->findByIdAndLockForUpdate(id:$userId);
    }

    public function update(string $userId, array $data): ?User
    {
        $user = $this->findById(userId:$userId);
        return $this->userRepository->update(user:$user, data:$data);
    }
}