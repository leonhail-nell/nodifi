<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Actions;

use App\Actions\MyCrm\SyncOrganisationWithMyCrm;
use App\Crm\Organisations\Exceptions\UnacknowledgedDuplicateOrganisationException;
use App\Enums\TrustType;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\MyCRM\Data\Contacts\Entities\CreateEntityData;
use App\MyCRM\Enums\EntityType;
use App\Nodifi\Enum\Kinds;
use App\User;
use App\Values\AustralianPhoneNumber;
use Carbon\CarbonInterface;

final readonly class CreateOrganisation
{
    public function __construct(
        private CheckForDuplicates $checkForDuplicates,
        private SyncOrganisationWithMyCrm $syncOrganisationWithMyCrm,
    ) {}

    public function __invoke(
        User $ownedByUser,
        Group $ownedByBrokerGroup,
        Kinds\Business $entityType,
        bool $duplicatesChecked = false,
        ?TrustType $trustType = null,
        ?string $abn = null,
        ?string $acn = null,
        ?string $legalName = null,
        ?string $businessName = null,
        ?string $externalId = null,
        ?CarbonInterface $abnRegistrationDate = null,
        ?CarbonInterface $gstRegistrationDate = null,
        ?string $businessBackground = null,
        ?string $website = null,
        ?string $phone = null,
    ): Organisation {
        $hasAllowableDuplicates = $this->checkForDuplicates
            ->__invoke(
                ownedByBrokerGroup: $ownedByBrokerGroup,
                abn: $abn,
                acn: $acn,
                legalName: $legalName,
                businessName: $businessName,
            )
            ->isNotEmpty();

        $hasStrictDuplicates = $this->checkForDuplicates
            ->__invoke(
                ownedByBrokerGroup: $ownedByBrokerGroup,
                abn: $abn,
                acn: $acn,
            )
            ->isNotEmpty();

        if ($hasStrictDuplicates || ($hasAllowableDuplicates && ! $duplicatesChecked)) {
            throw new UnacknowledgedDuplicateOrganisationException();
        }

        $mycrmId = $this->createInMyCrm(
            ownedByUser: $ownedByUser,
            entityType: $entityType,
            abn: $abn,
            acn: $acn,
            legalName: $legalName,
            businessName: $businessName,
            phone: $phone,
        );

        return Organisation::create([
            'mycrm_id' => $mycrmId,
            'owning_user_id' => $ownedByUser->id,
            'owning_broker_group_id' => $ownedByBrokerGroup->id,
            'kind_id' => $entityType,
            'trust_type' => $entityType->isTrust() ? $trustType : null,
            'abn' => $abn,
            'acn' => $acn,
            'legal_name' => $legalName,
            'business_name' => $businessName,
            'phone' => $phone ? AustralianPhoneNumber::make($phone) : null,
            'external_id' => $externalId,
            'abn_registration_date' => $abnRegistrationDate,
            'gst_registration_date' => $gstRegistrationDate,
            'business_background' => $businessBackground,
            'website' => $website,
        ]);
    }

    /**
     * Create the organisation in MyCRM if the owner has a MyCRM account.
     *
     * @return int|null The MyCRM entity ID, or null if not synced
     */
    private function createInMyCrm(
        User $ownedByUser,
        Kinds\Business $entityType,
        ?string $abn,
        ?string $acn,
        ?string $legalName,
        ?string $businessName,
        ?string $phone,
    ): ?int {
        if (blank($ownedByUser->mycrm_id)) {
            return null;
        }

        return $this->syncOrganisationWithMyCrm->createEntity(
            adviserId: (int) $ownedByUser->mycrm_id,
            data: new CreateEntityData(
                type: EntityType::fromLabel($entityType->label),
                businessNumber: $abn,
                companyNumber: $acn,
                name: $legalName ?? '',
                companyName: $businessName,
                industryCode: null,
                email: null,
                phoneNumber: $phone,
                notes: null,
                allocatedAdviserId: (int) $ownedByUser->mycrm_id,
                addresses: [],
            ),
        );
    }
}
