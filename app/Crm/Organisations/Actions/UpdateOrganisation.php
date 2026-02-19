<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Actions;

use App\Actions\MyCrm\SyncOrganisationWithMyCrm;
use App\Enums\TrustType;
use App\Models\Crm\Organisation;
use App\MyCRM\Data\Contacts\Entities\UpdateEntityData;
use App\Nodifi\Enum\Kinds;
use App\Values\AustralianPhoneNumber;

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

        $this->updateInMyCrm($organisation);

        return $organisation;
    }

    /**
     * Update the organisation in MyCRM if it has a mycrm_id and owner has mycrm_id.
     */
    private function updateInMyCrm(Organisation $organisation): void
    {
        if (blank($organisation->mycrm_id) || blank($organisation->owner?->mycrm_id)) {
            return;
        }

        $this->syncOrganisationWithMyCrm->updateEntity(
            mycrmId: $organisation->mycrm_id,
            adviserId: (int) $organisation->owner->mycrm_id,
            data: new UpdateEntityData(
                businessNumber: $organisation->abn,
                companyNumber: $organisation->acn,
                name: $organisation->legal_name,
                companyName: $organisation->business_name,
                industryCode: null,
                email: null, // Organisation model doesn't have email field
                phoneNumber: $organisation->phone?->value(),
                notes: null,
            ),
        );
    }
}
