<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Resources\Contact;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class TrustApplicant extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $uniqueID;

    public string $applicantType;

    public string $businessNameSameAsTrustName;

    public string $trustName;

    public Contact $contact;

    /** @var \App\Nodifi\Lixi\Resources\Income[]|null */
    public ?array $income;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\Trustee[]|null */
    public ?array $trustee;
}
