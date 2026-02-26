<?php

declare(strict_types=1);

namespace App\Crm\Actions;

use App\Calculators\FinancialScorecards\Actions\CreateEntityScorecard;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Crm\Organisation;

class SaveBusinessFromOrganisation
{
    public function __construct(
        protected CreateEntityScorecard $createScorecard,
    ) {}

    public function __invoke(
        Organisation $organisation,
        Application $application,
        ?Business $business = null,
    ): Business {
        $business ??= Business::forceCreate([
            'application_id' => $application->id,
        ]);

        $business->forceFill([
            'kind_id' => $organisation->kind_id,
            'organisation_id' => $organisation->id,
            'business_legal_name' => $organisation->legal_name,
            'registered_business_name' => $organisation->business_name,
            'abn_number' => $organisation->abn,
            'acn_number' => $organisation->acn,
            'trust_type' => $organisation->trust_type,
            'date_registered_abn' => $organisation->abn_registration_date,
            'date_registered_gst' => $organisation->gst_registration_date,
            'gst_registered' => YesNo::fromBooleanValue(filled($organisation->gst_registration_date))?->value,
            'notes' => $organisation->business_background,
            'website' => $organisation->website,
            'business_phone_number' => $organisation->phone?->value(),
        ])->save();

        if ($organisation->primaryBusinessLocation) {
            tap($business->current_address ?: $business->addresses()->create())->forceFill([
                'application_id' => $application->id,
                'street_number' => $organisation->primaryBusinessLocation->street_number,
                'street_name' => $organisation->primaryBusinessLocation->street_name,
                'street_type' => $organisation->primaryBusinessLocation->street_type,
                'suburb' => $organisation->primaryBusinessLocation->suburb,
                'state' => $organisation->primaryBusinessLocation->state,
                'postcode' => $organisation->primaryBusinessLocation->postcode,
                'country' => $organisation->primaryBusinessLocation->country,
            ])->save();
        }

        $this->createScorecard->__invoke($business);

        return $business->refresh();
    }
}
