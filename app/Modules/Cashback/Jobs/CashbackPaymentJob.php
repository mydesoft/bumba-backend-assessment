<?php

namespace App\Modules\Cashback\Jobs;

use App\Modules\Cashback\Enums\CashbackStatusEnum;
use App\Modules\Cashback\Services\CashbackService;
use App\Modules\Payment\DTOs\Request\BankTransferRequestDto;
use App\Modules\Payment\Services\PaymentService;
use App\Modules\User\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CashbackPaymentJob implements ShouldQueue
{
    use Queueable;

    public $tries = 2;
    /**
     * Create a new job instance.
     */
    public function __construct(public User $user)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(CashbackService $cashbackService, PaymentService $paymentService): void
    {
        $cashbackAmount = config('app.amount');
        $userCashback = $cashbackService->createCashbackTransaction(amount:$cashbackAmount, user:$this->user);

        $paymentRequest = new BankTransferRequestDto(
            $cashbackAmount,
            $this->user->name,
            $this->user->account_number,
            $this->user->bank_code,
            'Badge unlock cashback',
            $userCashback->reference
        );
        
        $paymentService->makePayment(data:(array)$paymentRequest);

        //In live environment scenario Transaction  status will be updated via webhook as extra verification leg.
        $cashbackService->update(cashback:$userCashback, data:['status' => CashbackStatusEnum::PAID->value]);

    }
}
