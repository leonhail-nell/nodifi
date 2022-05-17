<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\PreferredContactCompany;
use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\Contact\ContactPerson;
use App\Nodifi\Lixi\Resources\Types\Duration;
use App\Nodifi\Lixi\Resources\Types\Phone;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Contact extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?string $x_MailingAddress;

    public ?string $x_PrincipalTradingAddress;

    public ?string $x_RegisteredAddress;

    public ?ContactPerson $contactPerson;

    public ?DateTimeImmutable $principalTradingAddressStartDate;

    public ?DateTimeImmutable $registeredAddressStartDate;

    public ?Duration $principalTradingAddressDuration;

    public ?Duration $registeredAddressDuration;

    public ?Phone $officeFax;

    public ?Phone $officeMobile;

    public ?Phone $officePhone;

    public ?PreferredContactCompany $preferredContact;

    public ?string $email;

    public ?string $webAddress;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'preferredContact' => PreferredContactCompany::tryFrom(data_get($parameters, 'preferredContact')),
            'principalTradingAddressStartDate' => $this->parseDate(data_get($parameters, 'principalTradingAddressStartDate')),
            'registeredAddressStartDate' => $this->parseDate(data_get($parameters, 'registeredAddressStartDate')),
        ]));
    }
}
