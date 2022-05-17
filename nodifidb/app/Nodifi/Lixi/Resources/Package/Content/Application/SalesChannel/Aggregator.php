<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel;

use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\LicenceType;
use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\Aggregator\Contact;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Aggregator extends FlexibleDataTransferObject
{
    use UniquelyIdentified;

    public ?Contact $contact;

    public ?LicenceType $licenceType;

    public ?string $ABN;

    public ?string $CRMReferenceNumber;

    public ?string $accreditationNumber;

    public ?string $companyName;

    public ?string $licenceNumber;

    public ?string $otherIdentifier;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'licenceType' => LicenceType::tryFrom(data_get($parameters, 'licenceType')),
        ]));
    }
}
