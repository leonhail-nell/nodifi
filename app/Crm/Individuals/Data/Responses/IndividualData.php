<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Data\Responses;

use App\Crm\Data\Responses\OwnerData;
use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\Data\Data;
use App\Data\FullAddress;
use App\Models\Crm\Individual;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class IndividualData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly ?OwnerData $owner,
        public readonly bool $isArchived,
        public readonly string $firstName,
        public readonly ?string $lastName,
        public readonly bool $isSoleTrader,
        public readonly ?string $middleName,
        public readonly ?string $preferredName,
        public readonly ?string $phone,
        public readonly ?string $email,
        public readonly ?CarbonInterface $dateOfBirth,
        public readonly ?FullAddress $residentialAddress,
        public readonly ?FullAddress $postalAddress,
        public readonly ?string $abn,
        public readonly ?string $legalEntityName,
        public readonly ?string $businessName,
        public readonly ?FullAddress $primaryBusinessLocation,
        public readonly ?string $website,
        public readonly ?CarbonInterface $abnRegistrationDate,
        public readonly ?CarbonInterface $gstRegistrationDate,
        public readonly ?string $businessBackground,
        public bool $isIntroducer,
        public bool $isActiveIntroducer,
        public bool $isActiveIntroducerContact,
        public string $introducerUserId,
        public string $introducerGroupId,
        public bool $isIntroducerReferrer,
        public bool $isIntroducerSupport,
        public readonly ?IntroducerAgreementType $introducerAgreementType,
        public readonly ?IntroducerCategory $introducerCategory,
        public readonly ?string $introducerOtherCategory,
        public readonly ?string $introducerPrimaryEmail,
        public readonly ?string $introducerSecondaryEmail,
        public readonly ?string $introducerBankAccountName,
        public readonly ?string $introducerBankAccountBsb,
        public readonly ?string $introducerBankAccountNumber,
        public readonly ?string $fullname,
    ) {}

    public static function fromIndividual(Individual $individual): self
    {
        return new self(
            id: $individual->id,
            owner: OwnerData::tryFromUser($individual->owner),
            isArchived: $individual->is_archived,
            firstName: $individual->first_name,
            lastName: $individual->last_name,
            isSoleTrader: $individual->is_sole_trader,
            middleName: $individual->middle_name,
            preferredName: $individual->preferred_name,
            phone: $individual->phone?->value(),
            email: $individual->email,
            dateOfBirth: $individual->date_of_birth,
            residentialAddress: filled($individual->residentialAddress)
                ? FullAddress::fromAddressModel($individual->residentialAddress)
                : null,
            postalAddress: filled($individual->postalAddress)
                ? FullAddress::fromAddressModel($individual->postalAddress)
                : null,
            abn: $individual->abn,
            legalEntityName: $individual->legal_entity_name,
            businessName: $individual->business_name,
            primaryBusinessLocation: filled($individual->primaryBusinessLocation)
                ? FullAddress::fromAddressModel($individual->primaryBusinessLocation)
                : null,
            website: $individual->website,
            abnRegistrationDate: $individual->abn_registration_date,
            gstRegistrationDate: $individual->gst_registration_date,
            businessBackground: $individual->business_background,
            isIntroducer: $individual->isIntroducer(),
            isActiveIntroducer: $individual->isIntroducer()
                && $individual->is_sole_trader
                && $individual->introducer_agreement_type?->isIntroducer(),
            isActiveIntroducerContact: $individual
                ->introducerUsers
                ->map->defaultGroup
                ->flatMap(fn ($group) => $group?->introducerOrganisations ?: [])
                ->contains(fn ($organisation) => $organisation->owning_broker_group_id === $individual->owning_broker_group_id),
            introducerUserId: $individual
                ->introducerUsers
                ->reject->isAfxUser()
                ->first()
                ?->id ?: '',
            introducerGroupId: $individual
                ->introducerUsers
                ->reject->isAfxUser()
                ->first()
                ?->defaultGroupOrFail()
                ->id ?: '',
            isIntroducerReferrer: (bool) $individual
                ->introducerUsers
                ->reject->isAfxUser()
                ->first()
                ?->userSetting
                ?->introducer,
            isIntroducerSupport: (bool) $individual
                ->introducerUsers
                ->reject->isAfxUser()
                ->first()
                ?->userSetting
                ?->introducer_support,
            introducerAgreementType: $individual->introducer_agreement_type,
            introducerCategory: $individual->introducer_category,
            introducerOtherCategory: $individual->introducer_other_category,
            introducerPrimaryEmail: $individual->introducer_primary_email,
            introducerSecondaryEmail: $individual->introducer_secondary_email,
            introducerBankAccountName: $individual->introducer_bank_account_name,
            introducerBankAccountBsb: $individual->introducer_bank_account_bsb,
            introducerBankAccountNumber: $individual->introducer_bank_account_number,
            fullname: $individual->display_name,
        );
    }
}
