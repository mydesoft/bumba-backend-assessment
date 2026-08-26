<?php

namespace App\Modules\Cashback\Models;

use App\Traits\UuidTrait;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'amount', 'reference', 'status'])]

class Cashback extends Model
{
    use UuidTrait;
}
