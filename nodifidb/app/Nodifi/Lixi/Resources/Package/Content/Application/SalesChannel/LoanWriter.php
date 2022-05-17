<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel;

use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\LicenceType;
use App\Nodifi\Lixi\Enum\NameTitle;
use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\LoanWriter\Contact;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LoanWriter extends FlexibleDataTransferObject
{
    use UniquelyIdentified;

    public ?Contact $contact;

    public ?LicenceType $licenceType;

    public ?NameTitle $nameTitle;

    public ?string $accreditationNumber;

    public ?string $department;

    public ?string $firstName;

    public ?string $licenceNumber;

    public ?string $managerName;

    public ?string $otherIdentifier;

    public ?string $personRole;

    public ?string $surname;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\LoanWriter\DelegatedRecipient[]|null */
    public ?array $delegatedRecipient;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'licenceType' => LicenceType::tryFrom(data_get($parameters, 'licenceType')),
            'nameTitle' => NameTitle::tryFrom(data_get($parameters, 'nameTitle')),
        ]));
    }
}
