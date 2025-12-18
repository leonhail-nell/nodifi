<?php

declare(strict_types=1);

namespace App\Crm\Deals\Data\Responses;

use App\Data\Data;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\ApplicantType;
use App\Values\AustralianPhoneNumber;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class InvolvedPartyRowData extends Data
{
    public function __construct(
        public readonly ApplicantType $partyType,
        public readonly string $id,
        public readonly string $name,
        /** @var array<\App\Nodifi\Enum\Kinds\Part> $roles */
        public readonly array $roles,
        public readonly ?string $phone,
        public readonly ?string $email,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new self(
            partyType: ApplicantType::person(),
            id: $person->id,
            name: $person->display_name,
            roles: $person->roles->all(),
            phone: filled($person->mobile_phone)
                ? AustralianPhoneNumber::make($person->mobile_phone)->value()
                : null,
            email: $person->email,
        );
    }

    public static function fromBusiness(Business $business): self
    {
        return new self(
            partyType: ApplicantType::business(),
            id: $business->id,
            name: $business->display_name,
            roles: $business->roles->all(),
            phone: filled($business->business_phone_number)
                ? AustralianPhoneNumber::make($business->business_phone_number)->value()
                : null,
            email: null,
        );
    }

    public static function fromPersonOrBusiness(Person|Business $entity): self
    {
        return $entity instanceof Person
            ? self::fromPerson($entity)
            : self::fromBusiness($entity);
    }
}
