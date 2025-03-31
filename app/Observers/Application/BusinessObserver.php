<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Documents\Actions\VoidDocument;
use App\Models\Application\Business;

class BusinessObserver
{
    public function __construct(
        private readonly VoidDocument $voidDocument,
    ) {}

    public function updated(Business $business): void
    {
        if ($business->application) {
            $this->voidDocument->__invoke($business->application);
        }
    }
}
