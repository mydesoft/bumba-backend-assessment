<?php
namespace App\Modules\Payment\DTOs\Request;

class BankTransferRequestDto {

    public function __construct(
        public mixed $amount,
        public string $senderName,
        public string $accountNumber,
        public string $bankCode,
        public string $narration,
        public string $requestReference,
    ){}
}