<?php

namespace App\Modules\Payment\Models;

use App\Traits\UuidTrait;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'reference', 'provider', 'amount', 'status'])]
class PaymentHistory extends Model
{
    use UuidTrait;
}
