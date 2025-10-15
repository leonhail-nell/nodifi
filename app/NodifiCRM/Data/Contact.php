<?php

declare(strict_types=1);

namespace App\NodifiCRM\Data;

use App\Models\Application\Person;
use Illuminate\Contracts\Support\Arrayable;

final readonly class Contact implements Arrayable
{
    public function __construct(
        private ?string $recordTypeId,
        private ?string $firstName,
        private ?string $middleName,
        private ?string $lastName,
        private ?string $mobilePhone,
        private ?string $birthdate,
        private ?string $email,
        private ?string $nodifiId,
        private ?string $accountId,
    ) {}

    public static function fromPerson(Person $person, string $accountId): self
    {
        return new self(
            recordTypeId: config('services.salesforce.instances.nodificrm.record_types.contact'),
            firstName: $person->first_name,
            middleName: $person->middle_name,
            lastName: $person->last_name,
            mobilePhone: $person->mobile_phone,
            birthdate: $person->date_of_birth?->format('Y-m-d'),
            email: $person->email,
            nodifiId: $person->id,
            accountId: $accountId,
        );
    }

    public function toArray(): array
    {
        return [
            'RecordTypeId' => $this->recordTypeId,
            'FirstName' => $this->firstName,
            'MiddleName' => $this->middleName,
            'LastName' => $this->lastName,
            'MobilePhone' => $this->mobilePhone,
            'Birthdate' => $this->birthdate,
            'Email' => $this->email,
            'NodifiID__c' => $this->nodifiId,
            'AccountId' => $this->accountId,
        ];
    }
}
