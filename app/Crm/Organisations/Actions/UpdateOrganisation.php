<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Actions;

use App\Actions\MyCrm\SyncOrganisationWithMyCrm;
use App\Enums\TrustType;
use App\Models\Crm\Organisation;
use App\MyCRM\Data\Contacts\Entities\CreateEntityData;
use App\MyCRM\Data\Contacts\Entities\UpdateEntityData;
use App\Nodifi\Enum\Kinds;
use App\Values\AustralianPhoneNumber;

use function Illuminate\Support\defer;

final readonly class UpdateOrganisation
{
    public function __construct(private SyncOrganisationWithMyCrm $syncOrganisationWithMyCrm) {}

    public function __invoke(
        Organisation $organisation,
        Kinds\Business $entityType,
        ?string $abn = null,
        ?string $acn = null,
        ?string $legalName = null,
        ?string $businessName = null,
        ?string $phone = null,
        ?TrustType $trustType = null,
        bool $deferMyCrmSync = true,
    ): Organisation {
        $organisation->update([
            'kind_id' => $entityType,
            'abn' => $abn,
            'acn' => $acn,
            'legal_name' => $legalName,
            'business_name' => $businessName,
            'phone' => filled($phone) ? AustralianPhoneNumber::make($phone) : null,
            'trust_type' => $entityType->isTrust() ? $trustType : null,
        ]);

        $organisation->refresh();

        $deferMyCrmSync
            ? defer(fn () => $this->syncWithMyCrm($organisation))
            : $this->syncWithMyCrm($organisation);

        return $organisation;
    }

    /**
     * Sync the organisation with MyCRM — creating if no mycrm_id exists, updating otherwise.
     */
    private function syncWithMyCrm(Organisation $organisation): void
    {
        if (blank($organisation->owner?->mycrm_id)) {
            return;
        }

        if (blank($organisation->mycrm_id)) {
            $mycrmId = rescue(
                fn () => $this->syncOrganisationWithMyCrm->createEntity(
                    adviserId: (int) $organisation->owner->mycrm_id,
                    data: CreateEntityData::fromOrganisation($organisation),
                ),
            );

            if (filled($mycrmId)) {
                $organisation->update(['mycrm_id' => $mycrmId]);
            }

            return;
        }

        rescue(
            fn () => $this->syncOrganisationWithMyCrm->updateEntity(
                mycrmId: $organisation->mycrm_id,
                adviserId: (int) $organisation->owner->mycrm_id,
                data: UpdateEntityData::fromOrganisation($organisation),
            ),
        );
    }
}
