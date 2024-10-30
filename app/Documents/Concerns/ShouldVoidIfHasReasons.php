<?php

declare(strict_types=1);

namespace App\Documents\Concerns;

trait ShouldVoidIfHasReasons
{
    public function shouldVoid(): bool
    {
        return $this->reasons()->isNotEmpty();
    }
}
