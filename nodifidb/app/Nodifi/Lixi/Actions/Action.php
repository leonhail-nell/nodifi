<?php

namespace App\Nodifi\Lixi\Actions;

use App\Nodifi\Concerns\Makeable;

abstract class Action
{
    use Makeable;

    abstract public function execute(): void;
}
