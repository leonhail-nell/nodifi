<?php

declare(strict_types=1);

namespace App\Crm\Actions;

use App\Jobs\Crm\SyncOrganisationWithMyCrmJob;
use App\Models\Application\Business;
use App\Models\Crm\Organisation;
use App\Values\AustralianPhoneNumber;

final readonly class EnrichOrganisationFromBusiness
{
    /**
     * Fill blank Organisation fields from Business data.
     *
     * Only updates fields that are currently null/blank. Dispatches
     * `SyncOrganisationWithMyCrmJob` if any field changed.
     *
     * @return bool Whether any fields were updated.
     */
    public function __invoke(Organisation $organisation, Business $business): bool
    {
        $updates = [];

        if (blank($organisation->abn) && filled($business->abn_number)) {
            $updates['abn'] = (string) $business->abn_number;
        }

        if (blank($organisation->acn) && filled($business->acn_number)) {
            $updates['acn'] = (string) $business->acn_number;
        }

        if (blank($organisation->legal_name) && filled($business->business_legal_name)) {
            $updates['legal_name'] = $business->business_legal_name;
        }

        if (blank($organisation->business_name) && filled($business->registered_business_name)) {
            $updates['business_name'] = $business->registered_business_name;
        }

        if (blank($organisation->phone) && filled($business->business_phone_number)) {
            $phone = AustralianPhoneNumber::make((string) $business->business_phone_number);

            if ($phone->isValid()) {
                $updates['phone'] = $phone;
            }
        }

        if (blank($organisation->abn_registration_date) && filled($business->date_registered_abn)) {
            $updates['abn_registration_date'] = $business->date_registered_abn;
        }

        if (blank($organisation->gst_registration_date) && filled($business->date_registered_gst)) {
            $updates['gst_registration_date'] = $business->date_registered_gst;
        }

        if (blank($organisation->business_background) && filled($business->notes)) {
            $updates['business_background'] = $business->notes;
        }

        if (blank($organisation->website) && filled($business->website)) {
            $updates['website'] = $business->website;
        }

        if (empty($updates)) {
            return false;
        }

        $organisation->update($updates);

        SyncOrganisationWithMyCrmJob::dispatch($organisation);

        return true;
    }
}
