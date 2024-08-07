<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel;

use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\LicenceType;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\Aggregator\Contact;

class Aggregator extends LixiDataTransferObject
{
    use UniquelyIdentified;

    public ?string $ABN;

    public ?string $accreditationNumber;

    public ?string $companyName;

    public ?Contact $contact;

    public ?string $CRMReferenceNumber;

    public ?string $licenceNumber;

    public ?LicenceType $licenceType;

    public ?string $otherIdentifier;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'licenceType' => LicenceType::tryFrom(data_get($parameters, 'licenceType')),
        ]));
    }
}
