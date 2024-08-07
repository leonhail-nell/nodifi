<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel;

use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\LicenceType;
use App\Nodifi\Lixi\Enum\NameTitle;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\LoanWriter\Contact;

class LoanWriter extends LixiDataTransferObject
{
    use UniquelyIdentified;

    public ?string $accreditationNumber;

    public ?Contact $contact;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\LoanWriter\DelegatedRecipient[]|null */
    public ?array $delegatedRecipient;

    public ?string $department;

    public ?string $firstName;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\LoanWriter\LenderAccreditation[]|null */
    public ?array $lenderAccreditation;

    public ?string $licenceNumber;

    public ?LicenceType $licenceType;

    public ?string $managerName;

    public ?NameTitle $nameTitle;

    public ?string $otherIdentifier;

    public ?string $personRole;

    public ?string $surname;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'licenceType' => LicenceType::tryFrom(data_get($parameters, 'licenceType')),
            'nameTitle' => NameTitle::tryFrom(data_get($parameters, 'nameTitle')),
        ]));
    }
}
