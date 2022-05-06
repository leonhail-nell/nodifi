<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class EmailAddress extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $email;

    public ?string $emailType;
}
