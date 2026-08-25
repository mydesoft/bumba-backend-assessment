<?php

namespace App\Modules\Badge\Models;

use App\Traits\UuidTrait;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'slug', 'value', 'step', 'status'])]

class Badge extends Model
{
    use UuidTrait;
}
