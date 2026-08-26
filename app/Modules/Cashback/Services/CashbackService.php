<?php

namespace App\Modules\Cashback\Services;

use App\Modules\Cashback\Enums\CashbackStatusEnum;
use App\Modules\Cashback\Models\Cashback;
use App\Modules\Cashback\Repositories\CashbackRepository;
use App\Modules\User\Models\User;


class CashbackService
{

    public function __construct(public CashbackRepository $cashbackRepository) {}

    public function createCashbackTransaction(int $amount, User $user): ?Cashback
    {

        $data = [
            'user_id' => $user->id,
            'reference' => generateReference(Cashback::class),
            'amount' => convertToBaseUnit($amount),
            'status' => CashbackStatusEnum::PENDING->value,
        ];
        $cashback = $this->cashbackRepository->create(data: $data);

        return $cashback;
    }

    public function update(Cashback $cashback, array $data): Cashback
    {
        $cashback = $this->cashbackRepository->update(cashback: $cashback, data: $data);
        return $cashback;
    }
}
