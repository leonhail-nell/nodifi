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
use App\Values\AustralianPhoneNumber;
use Illuminate\Database\Eloquent\Collection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class InvolvedPartyRowData extends Data
{
    public function __construct(
        public readonly ApplicantType $partyType,
        public readonly string $id,
        public readonly ?string $individualId,
        public readonly ?string $organisationId,
        public readonly string $name,
        /** @var \App\Crm\Deals\Enum\KeyPartyRole[] */
        public readonly array $roles,
        public readonly ?string $purpose,
        public readonly ?string $phone,
        public readonly ?string $email,
    ) {}

    public static function fromPerson(Person $person, Application $application): self
    {
        return new self(
            partyType: ApplicantType::person(),
            id: $person->id,
            individualId: $person->individual_id !== null ? (string) $person->individual_id : null,
            organisationId: null,
            name: $person->display_name,
            roles: self::resolveRoles($person, $application),
            purpose: self::resolvePurpose($person->parentParts),
            phone: filled($person->mobile_phone)
                ? AustralianPhoneNumber::make($person->mobile_phone)->value()
                : null,
            email: $person->email,
        );
    }

    public static function fromBusiness(Business $business, Application $application): self
    {
        $parts = $business->parentParts;

        return new self(
            partyType: ApplicantType::business(),
            id: $business->id,
            individualId: null,
            organisationId: $business->organisation_id,
            name: $business->display_name,
            roles: self::resolveRoles($business, $application),
            purpose: self::resolvePurpose($parts),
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

    /**
     * @return array<KeyPartyRole>
     */
    private static function resolveRoles(Person|Business $entity, Application $application): array
    {
        $parts = $entity->parentParts;
        $entityRole = $entity instanceof Person ? KeyPartyRole::KeyIndividual : KeyPartyRole::KeyOrganisation;
        $hasRolesBeyondGuarantor = $parts->count() > $parts->filter(fn (Part $part) => $part->isGuarantor())->count();
        $hasRolesBeyondTrustee = $parts->count() > $parts->filter(fn (Part $part) => $part->isTrustee())->count();
        $applicantEntity = $application->loanOrFail()->primaryStructure()?->child;
        $isTrusteeOfApplicant = filled($applicantEntity) && $parts->contains(
            fn (Part $part) => $part->isTrustee()
                && $part->parent_partable_id === $applicantEntity->id
                && $part->parent_partable_type === $applicantEntity->getMorphClass(),
        );

        return match (true) {
            $parts->contains(fn (Part $part) => $part->isApplicant()) => [KeyPartyRole::Applicant],
            $parts->contains(fn (Part $part) => $part->isGuarantor()) => [KeyPartyRole::Guarantor, ...($hasRolesBeyondGuarantor ? [$entityRole] : [])],
            $parts->contains(fn (Part $part) => $part->isNonBorrowingSpouse()) => [KeyPartyRole::KeyIndividual],
            filled($parts->first(fn (Part $part) => $part->isSpecialPurposeVehicle())?->metadata->purpose) => [KeyPartyRole::Spv],
            $isTrusteeOfApplicant => [KeyPartyRole::Trustee, ...($hasRolesBeyondTrustee ? [$entityRole] : [])],
            default => [$entityRole],
        };
    }

    /**
     * @param  Collection<int, Part>  $parts
     */
    private static function resolvePurpose(Collection $parts): ?string
    {
        $purpose = $parts->firstWhere(fn (Part $part) => filled($part->metadata->purpose))?->metadata->purpose;

        return filled($purpose) ? $purpose : null;
    }

    public function sortPriority(): int
    {
        return $this->roles ? $this->roles[0]->sortPriority() : PHP_INT_MAX;
    }
}
