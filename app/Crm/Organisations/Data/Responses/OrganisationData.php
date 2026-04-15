<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Data\Responses;

use App\Crm\Data\Responses\OwnerData;
use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\Crm\Enums\TaggedRole;
use App\Data\Data;
use App\Data\FullAddress;
use App\Enums\TrustType;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class OrganisationData extends Data
{
    public function __construct(
        public string $id,
        public ?OwnerData $owner,
        public readonly bool $isArchived,
        public string $displayName,
        public string $displayType,
        /** @var TaggedRole[] $roles */
        public array $roles,
        public Kinds\Business $organisationType,
        public ?TrustType $trustType,
        public string $abn,
        public string $acn,
        public string $legalEntityName,
        public string $businessName,
        public string $businessBackground,
        public ?FullAddress $primaryBusinessLocation,
        public ?CarbonInterface $abnRegistrationDate,
        public ?CarbonInterface $gstRegistrationDate,
        public string $website,
        public ?string $phoneNumber,
        public bool $isIntroducer,
        public bool $isActiveIntroducer,
        public string $introducerGroupId,
        public string $introducerPrimaryEmail,
        public string $introducerSecondaryEmail,
        public string $introducerBankAccountNumber,
        public string $introducerBankAccountBsb,
        public string $introducerBankAccountName,
        public ?IntroducerAgreementType $introducerAgreementType,
        public ?IntroducerCategory $introducerCategory,
        public string $introducerOtherCategory,
    ) {}

    public static function fromOrganisation(Organisation $organisation): self
    {
        return new self(
            id: $organisation->id,
            owner: OwnerData::tryFromUser($organisation->owner),
            isArchived: $organisation->isArchived(),
            displayName: $organisation->display_name,
            displayType: $organisation->display_type,
            roles: $organisation->roles->all(),
            organisationType: $organisation->organisation_type,
            trustType: $organisation->trust_type,
            abn: $organisation->abn ?: '',
            acn: $organisation->acn ?: '',
            legalEntityName: $organisation->legal_name ?: '',
            businessName: $organisation->business_name ?: '',
            businessBackground: $organisation->business_background ?: '',
            primaryBusinessLocation: filled($organisation->primaryBusinessLocation)
                ? FullAddress::fromAddressModel($organisation->primaryBusinessLocation)
                : null,
            abnRegistrationDate: $organisation->abn_registration_date,
            gstRegistrationDate: $organisation->gst_registration_date,
            website: $organisation->website ?: '',
            phoneNumber: $organisation->phone?->value(),
            isIntroducer: $organisation->isIntroducer(),
            isActiveIntroducer: $organisation->isIntroducer()
                && $organisation->introducer_agreement_type?->isIntroducer(),
            introducerGroupId: $organisation->introducer_group_id ?: '',
            introducerPrimaryEmail: $organisation->introducer_primary_email ?: '',
            introducerSecondaryEmail: $organisation->introducer_secondary_email ?: '',
            introducerBankAccountName: $organisation->introducer_bank_account_name ?: '',
            introducerBankAccountNumber: $organisation->introducer_bank_account_number ?: '',
            introducerBankAccountBsb: $organisation->introducer_bank_account_bsb ?: '',
            introducerAgreementType: $organisation->introducer_agreement_type,
            introducerCategory: $organisation->introducer_category,
            introducerOtherCategory: $organisation->introducer_other_category ?: '',
        );
    }
}
