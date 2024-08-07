<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\LicenceType;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Funder\Contact;

class Funder extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $ABN;

    public ?string $ACN;

    /** @var float|int|null */
    public $amount;

    public ?string $companyName;

    public ?Contact $contact;

    public ?string $CRMReferenceNumber;

    public ?string $licenceNumber;

    public ?LicenceType $licenceType;

    public ?string $LOSReferenceNumber;

    public ?string $otherIdentifier;

    public ?string $x_LoanDetails;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'licenceType' => LicenceType::tryFrom(data_get($parameters, 'licenceType')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_LoanDetails',
        ];
    }
}
