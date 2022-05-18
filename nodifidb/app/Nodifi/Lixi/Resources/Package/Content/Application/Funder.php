<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\LicenceType;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Funder\Contact;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Funder extends FlexibleDataTransferObject
{
    use UniquelyIdentified;

    public ?string $ABN;

    public ?string $ACN;

    public ?string $CRMReferenceNumber;

    public ?string $LOSReferenceNumber;

    public ?string $companyName;

    public ?Contact $contact;

    public ?string $licenceNumber;

    public ?LicenceType $licenceType;

    public ?string $otherIdentifier;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'licenceType' => LicenceType::tryFrom(data_get($parameters, 'licenceType')),
        ]));
    }
}
