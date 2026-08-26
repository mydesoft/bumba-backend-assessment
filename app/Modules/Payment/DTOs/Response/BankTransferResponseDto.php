<?php
namespace App\Modules\Payment\DTOs\Response;

class BankTransferResponseDto {

    public function __construct(
        public mixed $status,
        public string $amount,
        public string $transactionStatus,
        public string $reference,
        public ?string $createdAt,
    )
    {
        
    }

    public static function fromJson(array $data): self
    {
        return new self(
            status : $data['data']['transfer']['status'],
            amount : $data['data']['transfer']['amount'],
            transactionStatus : $data['data']['transfer']['transactionStatus'],
            reference : $data['data']['transfer']['reference'],
            createdAt : $data['data']['transfer']['createdAt'],
        );
    }
}