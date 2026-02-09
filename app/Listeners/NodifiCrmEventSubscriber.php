<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Actions\Crm\SyncIndividualFromNodifiCrmContact;
use App\Actions\Crm\SyncOrganisationFromNodifiCrmAccount;
use App\Events\NodifiCrm\AccountCreated;
use App\Events\NodifiCrm\AccountUpdated;
use App\Events\NodifiCrm\ContactCreated;
use App\Events\NodifiCrm\ContactUpdated;
use Illuminate\Events\Dispatcher;

class NodifiCrmEventSubscriber
{
    public function __construct(
        private SyncIndividualFromNodifiCrmContact $syncIndividual,
        private SyncOrganisationFromNodifiCrmAccount $syncOrganisation,
    ) {}

    public function handleContactCreated(ContactCreated $event): void
    {
        $this->syncIndividual->__invoke($event->contact);
    }

    public function handleContactUpdated(ContactUpdated $event): void
    {
        $this->syncIndividual->__invoke($event->contact);
    }

    public function handleAccountCreated(AccountCreated $event): void
    {
        $this->syncOrganisation->__invoke($event->account);
    }

    public function handleAccountUpdated(AccountUpdated $event): void
    {
        $this->syncOrganisation->__invoke($event->account);
    }

    public function subscribe(Dispatcher $events): void
    {
        $events->listen(ContactCreated::class, [self::class, 'handleContactCreated']);
        $events->listen(ContactUpdated::class, [self::class, 'handleContactUpdated']);
        $events->listen(AccountCreated::class, [self::class, 'handleAccountCreated']);
        $events->listen(AccountUpdated::class, [self::class, 'handleAccountUpdated']);
    }
}
