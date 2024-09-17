<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Events\Application\Created;

class BroadcastsCreation extends LixiAction
{
    public function execute(): void
    {
        Created::dispatch($this->getApplication());
    }
}
