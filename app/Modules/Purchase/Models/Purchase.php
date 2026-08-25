<?php

namespace App\Modules\Purchase\Models;

use App\Modules\User\Models\User;
use App\Traits\UuidTrait;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Appends;

#[Fillable(['user_id', 'reference', 'product', 'amount'])]
#[Appends(['decimal_amount'])]

class Purchase extends Model
{
    use UuidTrait;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function decimalAmount(): Attribute
    {
        return new Attribute(
            get: fn () => floatval($this->amount / 100),
        );
    }
}
