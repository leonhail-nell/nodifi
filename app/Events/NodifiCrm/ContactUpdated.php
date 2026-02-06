<?php

declare(strict_types=1);

namespace App\Events\NodifiCrm;

use App\Salesforce\Data\ContactData;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class ContactUpdated
{
    use Dispatchable, SerializesModels;

    public function __construct(public ContactData $contact) {}
}
