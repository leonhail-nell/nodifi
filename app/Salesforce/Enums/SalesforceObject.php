<?php

declare(strict_types=1);

namespace App\Salesforce\Enums;

enum SalesforceObject: string
{
    case Account = 'Account';

    case Contact = 'Contact';
}
