<?php
namespace App\Modules\Payment\Http\Client;

use App\Modules\Payment\DTOs\Response\BankTransferResponseDto;
use App\Modules\Payment\DTOs\Response\ResolveAccountResponseDto;
use Illuminate\Http\Client\PendingRequest;

class ZojapayClient extends PendingRequest
{
    /**
     * Verify user account details
     * @param string $accountNumber
     * @param string $bankCode
     * @return ResolveAccountResponseDto
     */
    public function resolveAccount(string $accountNumber, string $bankCode): ResolveAccountResponseDto
    {
        $response = $this->post('/payments/verification', [
            'accountNumber' => $accountNumber,
            'bankCode' => $bankCode,
        ]);

        if ($response->failed()) {
           $response->throw();
        }
        return ResolveAccountResponseDto::fromJson($response->json());
    }

     /**
     * Make payment to user account
     * @param array $data
     * @return BankTransferResponseDto
     */
    public function transfer(array $data): BankTransferResponseDto
    {
        $response = $this->post('/payments/transfer', $data);

        if ($response->failed()) {
           $response->throw();
        }
        return BankTransferResponseDto::fromJson($response->json());
    }
}