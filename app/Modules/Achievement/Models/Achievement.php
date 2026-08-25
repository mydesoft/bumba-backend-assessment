<?php

namespace App\Modules\Achievement\Models;

use App\Traits\UuidTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'slug', 'status', 'step', 'requirement'])]

class Achievement extends Model
{
    use UuidTrait;
}
