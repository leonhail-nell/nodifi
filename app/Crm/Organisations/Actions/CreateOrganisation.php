<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Actions;

use App\Actions\MyCrm\SyncOrganisationWithMyCrm;
use App\Crm\Organisations\Exceptions\UnacknowledgedDuplicateOrganisationException;
use App\Enums\TrustType;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\MyCRM\Data\Contacts\Entities\CreateEntityData;
use App\Nodifi\Enum\Kinds;
use App\User;
use App\Values\AustralianPhoneNumber;
use Carbon\CarbonInterface;

use function Illuminate\Support\defer;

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
        bool $deferMyCrmSync = true,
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

        $organisation = Organisation::create([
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

        $this->syncWithMyCrm($organisation, $deferMyCrmSync);

        return $organisation;
    }

    private function syncWithMyCrm(Organisation $organisation, bool $deferMyCrmSync): void
    {
        if (blank($organisation->owner?->mycrm_id)) {
            return;
        }

        $syncMyCrm = function () use ($organisation): void {
            $mycrmId = rescue(
                fn () => $this->syncOrganisationWithMyCrm->createEntity(
                    adviserId: (int) $organisation->owner->mycrm_id,
                    data: CreateEntityData::fromOrganisation($organisation),
                ),
            );

            if (filled($mycrmId)) {
                $organisation->update(['mycrm_id' => $mycrmId]);
            }
        };

        $deferMyCrmSync ? defer($syncMyCrm) : $syncMyCrm();
    }
}
