<?php
namespace App\Modules\Payment\DTOs\Response;

class ResolveAccountResponseDto {
    
    public function __construct(
        public mixed $status,
        public ?string $accountNumber = null,
        public ?string $accountName = null,
        public ?string $bankName = null,
        public ?string $bankCode = null,
    )
    {
        
    }

    public static function fromJson(array $data): self
    {
        return new self(
            status : $data['verification']['status'],
            accountNumber : $data['verification']['accountNumber'],
            accountName : $data['verification']['accountName'],
            bankName : $data['verification']['bankName'],
            bankCode : $data['verification']['bankCode'],
        );
    }
}