<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Events\Application\Created;
use Illuminate\Support\Facades\Event;

class BroadcastsCreation extends LixiAction
{
    public function execute(): void
    {
        Event::dispatch(new Created($this->getApplication(), []));
    }
}
