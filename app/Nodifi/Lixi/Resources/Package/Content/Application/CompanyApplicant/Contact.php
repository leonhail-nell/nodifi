<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Enum\Kinds\Person;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\PreferredContactCompany;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Contact\ContactPerson;
use App\Nodifi\Lixi\Resources\Types\Duration;
use App\Nodifi\Lixi\Resources\Types\Phone;
use Carbon\CarbonInterface;

class Contact extends LixiDataTransferObject
{
    use ParsesDates;

    public ?ContactPerson $contactPerson;

    public ?string $email;

    public ?Phone $officeFax;

    public ?Phone $officeMobile;

    public ?Phone $officePhone;

    public ?PreferredContactCompany $preferredContact;

    public ?Duration $previousRegisteredAddressDuration;

    public ?CarbonInterface $previousRegisteredAddressEndDate;

    public ?CarbonInterface $previousRegisteredAddressStartDate;

    public ?Duration $principalTradingAddressDuration;

    public ?CarbonInterface $principalTradingAddressStartDate;

    public ?Duration $registeredAddressDuration;

    public ?CarbonInterface $registeredAddressStartDate;

    public ?string $webAddress;

    public ?string $x_MailingAddress;

    public ?string $x_PreviousRegisteredAddress;

    public ?string $x_PrincipalTradingAddress;

    public ?string $x_RegisteredAddress;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'preferredContact' => PreferredContactCompany::tryFrom(data_get($parameters, 'preferredContact')),
            'previousRegisteredAddressEndDate' => $this->parseDate(data_get($parameters, 'previousRegisteredAddressEndDate')),
            'previousRegisteredAddressStartDate' => $this->parseDate(data_get($parameters, 'previousRegisteredAddressStartDate')),
            'principalTradingAddressStartDate' => $this->parseDate(data_get($parameters, 'principalTradingAddressStartDate')),
            'registeredAddressStartDate' => $this->parseDate(data_get($parameters, 'registeredAddressStartDate')),
        ]));
    }

    public function toNodifi(): array
    {
        return [
            'kind_id' => Person::individual()->value,
            'first_name' => $this->contactPerson?->firstName,
            'last_name' => $this->contactPerson?->surname,
            'mobile_phone' => $this->officeMobile?->number,
            'other_phone' => $this->officePhone?->number,
            'email' => $this->email,
        ];
    }

    public function references(): array
    {
        return [
            'x_MailingAddress',
            'x_PreviousRegisteredAddress',
            'x_PrincipalTradingAddress',
            'x_RegisteredAddress',
        ];
    }
}
