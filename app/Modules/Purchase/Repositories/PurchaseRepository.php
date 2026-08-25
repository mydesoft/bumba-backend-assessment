<?php
namespace App\Modules\Purchase\Repositories;

use App\Modules\Purchase\Models\Purchase;

class PurchaseRepository {

    public function create(array $data): Purchase
    {
        return Purchase::create($data);
    }
}