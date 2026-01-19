<?php

declare(strict_types=1);

namespace App\NodifiCRM\Data;

use App\Models\Application\Person;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Str;

final readonly class Contact implements Arrayable
{
    public function __construct(
        public ?string $recordTypeId,
        public ?string $firstName,
        public ?string $middleName,
        public ?string $lastName,
        public ?string $mobilePhone,
        public ?string $birthdate,
        public ?string $email,
        public ?string $nodifiId,
        public ?string $accountId,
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

    public static function fromSalesforceArray(array $data): self
    {
        return new self(
            recordTypeId: null, // Not needed for fetched records
            firstName: $data['FirstName'] ?? null,
            middleName: $data['MiddleName'] ?? null,
            lastName: $data['LastName'] ?? null,
            mobilePhone: $data['MobilePhone'] ?? null,
            birthdate: $data['Birthdate'] ?? null,
            email: $data['Email'] ?? null,
            nodifiId: $data['NodifiID__c'] ?? $data['Id'] ?? null,
            accountId: $data['AccountId'] ?? null,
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

    public function displayName(): string
    {
        return Str::of(implode(' ', array_filter([
            $this->firstName,
            $this->middleName,
            $this->lastName,
        ])))->squish()->toString();
    }
}
