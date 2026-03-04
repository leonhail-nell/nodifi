<?php

declare(strict_types=1);

namespace App\Crm\Deals\Data\Responses;

use App\Crm\Deals\Enum\KeyPartyRole;
use App\Data\Data;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Nodifi\Enum\ApplicantType;
use App\Nodifi\Enum\Kinds;
use App\Values\AustralianPhoneNumber;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class InvolvedPartyRowData extends Data
{
    public function __construct(
        public readonly ApplicantType $partyType,
        public readonly string $id,
        public readonly string $name,
        public readonly string $roles,
        public readonly ?string $phone,
        public readonly ?string $email,
    ) {}

    public static function fromPerson(Person $person, Application $application): self
    {
        return new self(
            partyType: ApplicantType::person(),
            id: $person->id,
            name: $person->display_name,
            roles: self::resolveLabel($person, $application),
            phone: filled($person->mobile_phone)
                ? AustralianPhoneNumber::make($person->mobile_phone)->value()
                : null,
            email: $person->email,
        );
    }

    public static function fromBusiness(Business $business, Application $application): self
    {
        return new self(
            partyType: ApplicantType::business(),
            id: $business->id,
            name: $business->display_name,
            roles: self::resolveLabel($business, $application),
            phone: filled($business->business_phone_number)
                ? AustralianPhoneNumber::make($business->business_phone_number)->value()
                : null,
            email: null,
        );
    }

    public static function fromPersonOrBusiness(Person|Business $entity, Application $application): self
    {
        return $entity instanceof Person
            ? self::fromPerson($entity, $application)
            : self::fromBusiness($entity, $application);
    }

    private static function resolveLabel(Person|Business $entity, Application $application): string
    {
        $parts = $entity->parentParts;

        if ($application->isConsumer()) {
            return match (true) {
                $parts->contains('kind_id', Kinds\Part::applicant()->value) => KeyPartyRole::Applicant->value,
                $parts->contains('kind_id', Kinds\Part::nonBorrowingSpouse()->value) => KeyPartyRole::KeyIndividual->value,
                default => '',
            };
        }

        $spvPart = $parts->first(fn (Part $part) => $part->isSpecialPurposeVehicle());

        return match (true) {
            $parts->contains(fn (Part $part) => $part->isApplicant()) => KeyPartyRole::Applicant->value,
            ! is_null($spvPart) => $spvPart->metadata->purpose,
            $entity instanceof Person => KeyPartyRole::KeyIndividual->value,
            $entity instanceof Business => KeyPartyRole::KeyOrganisation->value,
        };
    }
}
