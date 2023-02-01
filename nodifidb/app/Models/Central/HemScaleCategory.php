<?php

namespace App\Models\Central;

use App\Models\Model;

class HemScaleCategory extends Model
{
    public const SCALING = 1;

    public const SCALING_STATE = 3;

    public const STATE = 2;

    protected $connection = 'central';
}
