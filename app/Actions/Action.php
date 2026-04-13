<?php

declare(strict_types=1);

namespace App\Actions;

use App\Nodifi\Concerns\Makeable;

abstract class Action
{
    use Makeable;

    public function __construct() {}
}
