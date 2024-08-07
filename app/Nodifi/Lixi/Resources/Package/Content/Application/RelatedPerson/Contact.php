<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson;

use App\Nodifi\Lixi\Enum\ContactEmailType;
use App\Nodifi\Lixi\Enum\PreferredContactPerson;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Types\Phone;

class Contact extends LixiDataTransferObject
{
    public ?string $email;

    public ?ContactEmailType $emailType;

    public ?Phone $faxNumber;

    public ?Phone $homePhone;

    public ?Phone $mobile;

    public ?PreferredContactPerson $preferredContact;

    public ?Phone $workPhone;

    public ?string $x_Address;

    public ?string $x_MailingAddress;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'emailType' => ContactEmailType::tryFrom(data_get($parameters, 'emailType')),
            'preferredContact' => PreferredContactPerson::tryFrom(data_get($parameters, 'preferredContact')),
        ]));
    }

    public function number(): ?string
    {
        // If the contact defines a preferred contact method, try and fetch that
        if ($this->preferredContact &&
            ! $this->preferredContact->isEmail() &&
            /** @var \App\Nodifi\Lixi\Resources\Types\Phone $phone */
            ($phone = data_get($this, $this->preferredContact->label))
        ) {
            return $phone->number;
        }

        // Otherwise, try mobile, then work, and home phones
        if ($this->mobile) {
            return $this->mobile->number;
        }

        if ($this->workPhone) {
            return $this->workPhone->number;
        }

        if ($this->homePhone) {
            return $this->homePhone->number;
        }

        return null;
    }

    public function references(): array
    {
        return [
            'x_Address',
            'x_MailingAddress',
        ];
    }
}
