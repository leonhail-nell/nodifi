<?php

declare(strict_types=1);

namespace App\Crm\Actions;

use App\Crm\Organisations\Actions\CreateOrganisation;
use App\Models\Application\Address;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\User;

final readonly class SaveOrganisationFromBusiness
{
    public function __construct(
        private CreateOrganisation $createOrganisation,
    ) {}

    public function __invoke(
        Business $business,
        User $owner,
        Group $ownerGroup,
        bool $duplicateChecked,
    ): Organisation {
        $organisation = $this->createOrganisation->__invoke(
            ownedByUser: $owner,
            ownedByBrokerGroup: $ownerGroup,
            entityType: Kinds\Business::tryFrom($business->kind_id) ?: Kinds\Business::company(),
            trustType: $business->trust_type,
            duplicatesChecked: $duplicateChecked,
            legalName: $business->business_legal_name,
            businessName: $business->registered_business_name,
            abn: $business->abn_number,
            acn: $business->acn_number,
            abnRegistrationDate: $business->date_registered_abn,
            gstRegistrationDate: $business->date_registered_gst,
            businessBackground: $business->notes,
            website: $business->website,
            phone: $business->business_phone_number,
        );

        if (filled($currentAddress = $business->current_address)) {
            $organisation->primaryBusinessLocation()->associate(Address::forceCreate([
                'street_number' => $currentAddress->street_number,
                'street_name' => $currentAddress->street_name,
                'street_type' => $currentAddress->street_type,
                'suburb' => $currentAddress->suburb,
                'state' => $currentAddress->state,
                'postcode' => $currentAddress->postcode,
                'country' => $currentAddress->country,
            ]))->save();
        }

        $business->forceFill([
            'organisation_id' => $organisation->id,
        ])->save();

        return $organisation->refresh();
    }
}
