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
}