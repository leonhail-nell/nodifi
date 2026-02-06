<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Actions\Crm\SyncIndividualFromNodifiCrmContact;
use App\Events\NodifiCrm\ContactCreated;
use App\Events\NodifiCrm\ContactUpdated;
use Illuminate\Events\Dispatcher;

class NodifiCrmEventSubscriber
{
    public function __construct(
        private SyncIndividualFromNodifiCrmContact $syncIndividual,
    ) {}

    public function handleContactCreated(ContactCreated $event): void
    {
        $this->syncIndividual->__invoke($event->contact);
    }

    public function handleContactUpdated(ContactUpdated $event): void
    {
        $this->syncIndividual->__invoke($event->contact);
    }

    public function subscribe(Dispatcher $events): void
    {
        $events->listen(ContactCreated::class, [self::class, 'handleContactCreated']);
        $events->listen(ContactUpdated::class, [self::class, 'handleContactUpdated']);
    }
}
