<?php
namespace App\Modules\Cashback\Repositories;

use App\Modules\Cashback\Models\Cashback;

class CashbackRepository { 

    public function create(array $data): Cashback
    {
        return Cashback::create($data);
    }

    public function update(Cashback $cashback, array $data): Cashback
    {
        $cashback->update($data);
        
        return $cashback->refresh();
    }
}