<?php

namespace App\Modules\Purchase\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Purchase\Http\Requests\PurchaseRequest;
use App\Modules\Purchase\Http\Resources\PurchaseResource;
use App\Modules\Purchase\Services\PurchaseService;
use App\Traits\ResponseTrait;
use Illuminate\Http\JsonResponse;

class PurchaseController extends Controller
{
    use ResponseTrait;

    public function __construct(public readonly PurchaseService $purchaseService)
    {
       
    }

    public function purchaseOrder(PurchaseRequest $request): JsonResponse
    {
        $data = $request->validated();

        $purchase = $this->purchaseService->purchaseOrder(data:$data);

        return $this->created(body:['purchase' =>  new PurchaseResource($purchase)]);
    }

}
