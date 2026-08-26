<?php

namespace App\Modules\Payment\Services;

use App\Modules\Payment\DTOs\Response\BankTransferResponseDto;
use App\Modules\Payment\DTOs\Response\ResolveAccountResponseDto;
use App\Modules\Payment\Http\Client\ZojapayClient;


class PaymentService
{
    public function __construct(public ZojapayClient $client) {}

    public function resolveAccount(string $accountNumber, string $bankCode):ResolveAccountResponseDto
    {
        $resolveAccount = $this->client->resolveAccount(accountNumber:$accountNumber, bankCode:$bankCode);
        return $resolveAccount;
    }

    public function makePayment(array $data): ?BankTransferResponseDto
    {
        $resolveAccount = $this->resolveAccount(accountNumber: $data['accountNumber'], bankCode: $data['bankCode']);
        if ($resolveAccount->status === false) {
            return null;
        }

        $transfer = $this->client->transfer(data:$data);
        return $transfer;
    }

}
