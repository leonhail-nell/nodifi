<?php

declare(strict_types=1);

namespace App\Models\Knowledge;

use App\Models\Model as BaseModel;

abstract class Model extends BaseModel
{
    protected $connection = 'knowledge';

    protected $guarded = [];
}
