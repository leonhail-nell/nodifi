<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use App\Models\Application\Person;
use Illuminate\Support\Collection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ContactInformationData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public ?string $firstName,
        public ?string $lastName,
        public ?string $email,
        public ?string $mobile,
        /** @var \Illuminate\Support\Collection<\App\Enablement\Data\Responses\CurrentDocument> $currentDocuments */
        public Collection $currentDocuments,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new self(
            id: $person->id,
            name: $person->display_name,
            firstName: $person->first_name,
            lastName: $person->last_name,
            email: $person->email,
            mobile: $person->mobile_phone,
            currentDocuments: self::currentDocuments($person)
        );
    }

    private static function currentDocuments(Person $person): Collection
    {
        return collect([
            $person->privacyDisclosure ? CurrentDocument::fromPrivacyDisclosure($person->privacyDisclosure) : null,
            $person->brokerAcknowledgement ? CurrentDocument::fromBrokerAcknowledgement($person->brokerAcknowledgement) : null,
        ])->filter()->values();
    }
}
