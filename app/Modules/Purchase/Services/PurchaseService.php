<?php
namespace App\Modules\Purchase\Services;

use App\Modules\Purchase\Jobs\UserPurchaseJob;
use App\Modules\Purchase\Models\Purchase;
use App\Modules\Purchase\Repositories\PurchaseRepository;
use App\Modules\User\Services\UserService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Nette\UnexpectedValueException;

class PurchaseService
{
    public function __construct(
        public PurchaseRepository $purchaseRepository,
        public UserService $userService
    )
    {
       
    }
    public function purchaseOrder(array $data): Purchase
    {
        try {
            DB::beginTransaction();
            $data = [...$data, 'reference' => generateReference(Purchase::class), 'amount' => convertToBaseUnit($data['amount'])];
            $purchase = $this->purchaseRepository->create($data);
    
            $user = $this->userService->findById(userId:$data['user_id']);
            UserPurchaseJob::dispatch($user)->afterCommit();

            DB::commit();
        
            return $purchase->load('user');

        } catch (\Throwable $th) {
            DB::rollBack();
            Log::info('Unable to create purchase');
            throw new \UnexpectedValueException('Unable to create purchase');
        }
        
    }

}