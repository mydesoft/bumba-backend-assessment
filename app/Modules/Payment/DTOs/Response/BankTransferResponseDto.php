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
            status : $data['transfer']['status'],
            amount : $data['transfer']['amount'],
            transactionStatus : $data['transfer']['transactionStatus'],
            reference : $data['transfer']['reference'],
            createdAt : $data['transfer']['createdAt'],
        );
    }
}