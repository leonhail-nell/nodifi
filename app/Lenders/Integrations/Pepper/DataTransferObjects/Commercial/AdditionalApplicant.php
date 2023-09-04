<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants\Addresses;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants\ApplicantAsset;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants\Liability as PepperLiability;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants\OrganisationDetail;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants\PersonalDetails;
use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\Commercial\ApplicantType;
use App\Lenders\Integrations\Pepper\Enum\Commercial\RelationshipType;
use App\Models\Application\Asset;
use App\Models\Application\Business;
use App\Models\Application\Liability;
use App\Models\Application\Part;
use App\Models\Application\Person;

class AdditionalApplicant extends DataTransferObject
{
    public ?Addresses $addresses;

    /** @var \App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants\ApplicantAsset[]|null */
    public ?array $applicantAssets;

    public string $applicantId;

    public ApplicantType $applicantType;

    /** @var \App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants\Liability[]|null */
    public ?array $liabilities;

    public ?OrganisationDetail $organisationDetails;

    public ?PersonalDetails $personalDetails;

    /** @var string[] */
    public array $relatedApplicants;

    public RelationshipType $relationshipType;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'applicantId' => (string) $parameters['applicantId'],
            'applicantType' => ApplicantType::from($parameters['applicantType'] ?? null),
            'relationshipType' => RelationshipType::from($parameters['relationshipType'] ?? null),
        ]));
    }

    public static function fromPart(Part $part): ?static
    {
        return match (true) {
            $part->isPeople() => self::fromPerson($part->child),
            $part->isBusiness() => self::fromBusiness($part->child),
            default => null,
        };
    }

    public static function fromBusiness(Business $business): static
    {
        return new static([
            'relationshipType' => RelationshipType::fromNodifi($business->parentParts->first()->kind_type)->value,
            'applicantType' => ApplicantType::entity(),
            'applicantId' => $business->external_identifier,
            'relatedApplicants' => [(string) $business->application->primaryBusiness()->external_identifier],
            'organisationDetails' => OrganisationDetail::fromBusiness($business),
            'applicantAssets' => static::getApplicantAssets($business),
            'liabilities' => static::getLiabilities($business),
            'addresses' => Addresses::fromBusiness($business),

        ]);
    }

    public static function fromPerson(Person $person): static
    {
        return new static([
            'relationshipType' => RelationshipType::fromNodifi($person->parentParts->first()->kind_type)->value,
            'applicantType' => ApplicantType::individual(),
            'applicantId' => $person->external_identifier,
            'relatedApplicants' => static::getRelatedApplicants($person),
            'applicantAssets' => static::getApplicantAssets($person),
            'personalDetails' => PersonalDetails::fromPerson($person),
            'liabilities' => static::getLiabilities($person),
            'addresses' => Addresses::fromPerson($person),
        ]);
    }

    /**
     * @return \App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants\ApplicantAsset[]
     */
    private static function getApplicantAssets(Business|Person $entity): array
    {
        return $entity
            ->assets
            ->map(fn (Asset $asset) => ApplicantAsset::fromAsset($asset))
            ->values()
            ->toArray();
    }

    /**
     * @return \App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants\Liability[]
     */
    private static function getLiabilities(Business|Person $entity): array
    {
        return $entity
            ->liabilities
            ->map(fn (Liability $liability) => PepperLiability::fromLiability($liability))
            ->values()
            ->toArray();
    }

    /**
     * @return string[]
     */
    private static function getRelatedApplicants(Person $person): array
    {
        return $person->application->isCommercialIndividual()
            ? [(string) $person->application->primaryApplicant()->currentIncome()->external_identifier]
            : [(string) $person->parentParts->first()->parent->external_identifier];
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), only: [
            'applicantId',
            'applicantType',
            'relationshipType',
        ]);
    }
}
