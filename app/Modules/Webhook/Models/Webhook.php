<?php

namespace App\Modules\Webhook\Models;

use App\Traits\UuidTrait;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['payload', 'status', 'event', 'processed_at'])]

class Webhook extends Model
{
    use UuidTrait;

    protected $casts = [
        'payload' => 'array',
    ];
}
