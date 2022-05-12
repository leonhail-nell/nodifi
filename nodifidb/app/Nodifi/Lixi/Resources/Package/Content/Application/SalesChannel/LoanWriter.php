<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel;

use App\Nodifi\Lixi\Resources\Contact;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LoanWriter extends FlexibleDataTransferObject
{
    public string $nameTitle;

    public string $firstName;

    public string $surname;

    public Contact $contact;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\EmailAddress[]|null */
    public ?array $delegatedRecipient;
}
