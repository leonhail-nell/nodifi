<?php

declare(strict_types=1);

namespace App\Salesforce\Enums;

enum SalesforceObject: string
{
    case Account = 'Account';

    case Contact = 'Contact';

    case User = 'User';

    case Lead = 'Lead';

    case Opportunity = 'Opportunity';

    case Note = 'Note';

    case RecordType = 'RecordType';
}
