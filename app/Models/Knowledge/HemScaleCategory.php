<?php

declare(strict_types=1);

namespace App\Models\Knowledge;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class HemScaleCategory extends Model
{
    use HasFactory;

    public const SCALING = 1;

    public const SCALING_STATE = 3;

    public const STATE = 2;
}
