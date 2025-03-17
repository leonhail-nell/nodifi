<?php

namespace App\Nodifi\Services;

use App\Events\Lead\Expand;
use App\Http\Helpers\Business\TemplateHelpers;
use App\Models\Application\Application;
use App\Models\Application\Kind;
use App\Models\Application\Lead;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Service;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class LeadExpandService extends Service
{
    const LEAD_REQUIRED_FIELDS = [
        'application_type',
        'loan_type',
        'person_1_first_name',
        'person_1_last_name',
    ];

    const APP_TYPES_FOR_BUSINESS_APPLICANTS = [
        'CommercialCompany',
        'CommercialPartnership',
        'CommercialTrustIndividualTrustee',
        'CommercialTrustCompanyTrustee',
    ];

    const CONSUMER_APP_TYPES = [
        'ConsumerIndividual',
        'ConsumerIndividualNonBorrowingSpouse',
        'ConsumerJoint',
    ];

    const LEAD_ADDRESS_FIELDS = [
        'person_1_address_1_street_number' => 'street_number',
        'person_1_address_1_street_name' => 'street_name',
        'person_1_address_1_street_type' => 'street_type',
        'person_1_address_1_suburb' => 'suburb',
        'person_1_address_1_state' => 'state',
        'person_1_address_1_postcode' => 'postcode',
        'person_1_address_1_country' => 'country',
    ];

    const LEAD_PURCHASE_FIELDS = [
        'purchase_1_purchase_price' => 'purchase_price',
        'purchase_1_nvic' => 'nvic',
        'purchase_1_year_of_manufacture' => 'year_of_manufacture',
        'purchase_1_make' => 'make',
        'purchase_1_model' => 'model',
        'purchase_1_variant' => 'variant',
    ];

    // loans resource kinds
    const COMPANY_LOANS_RESOURCE_KIND = '2-2';

    const PARTNERSHIP_LOANS_RESOURCE_KIND = '2-3';

    const TRUST_LOANS_RESOURCE_KIND = '2-4';

    const INDIVIDUAL_LOANS_RESOURCE_KIND = '2-5';

    const SOLE_TRADER_LOANS_RESOURCE_KIND = '2-6';

    // parts resource kinds
    const APPLICANT_PARTS_RESOURCE_KIND = '3-2';

    const NON_BORROWING_SPOUSE_PARTS_RESOURCE_KIND = '3-6';

    const PARTNER_PARTS_RESOURCE_KIND = '3-7';

    const TRUSTEE_PARTS_RESOURCE_KIND = '3-13';

    // people resource kinds
    const INDIVIDUAL_PEOPLE_RESOURCE_KIND = '4-2';

    // purchase resource kinds
    const MOTOR_VEHICLE_PURCHASE_RESOURCE_KIND = '9-2';

    // businesses resource kinds
    const COMPANY_BUSINESSES_RESOURCE_KIND = '5-2';

    const PARTNERSHIP_BUSINESSES_RESOURCE_KIND = '5-3';

    const TRUST_BUSINESSES_RESOURCE_KIND = '5-4';

    protected $name = 'expand';

    /**
     * Expands the lead to a corresponding full app type.
     */
    public function expandTo(Lead $lead): void
    {
        Log::info('Preparing to expand lead `{lead}`', [
            'lead' => $lead->id,
        ]);

        if ($lead->expanded === 1) {
            Log::info('Lead `{lead}` has has already been expanded', [
                'lead' => $lead->id,
            ]);

            return;
        }

        $applicationType = $this->getApplicationType($lead);

        $this->ensureSufficientLeadData($applicationType, $lead);

        $application = $this->getApplicationThroughLead($lead);

        AppTemplateService::makeTemplate($application, $applicationType);

        $this->mapLeadDataToFam($lead, $application, $applicationType);

        Log::info('Lead `{lead}` has been successfully expanded.', [
            'lead' => $lead->id,
        ]);
    }

    protected function runService()
    {
        $data = $this->data();
        $resource = $data['resource'];
        $leadRecord = $data['record'];

        if ($resource != 'leads') {
            return;
        }

        $this->expandTo($leadRecord);
    }

    private function getApplicationType(Lead $lead)
    {
        return $this->sanitiseApplicationType($lead->application_type);
    }

    private function mapLeadDataToFam(Lead $lead, Application $application, string $applicationType)
    {
        // * Update Application Status and Stage if Scenario --------------------------------------------------------
        if (Form::tryFrom($lead->form)?->equals(Form::scenario()) ?: false) {
            $application->update([
                'status' => ApplicationStatus::draft(),
                'stage' => ApplicationStage::active(),
            ]);
        }

        // * Update Loan --------------------------------------------------------------------------------

        $loan = $application->loan()->first();
        $loan->update([
            'loan_type' => $lead->loan_type,
            'finance_for_business_purposes' => $lead->finance_for_business_purposes,
        ]);

        // * Update Person --------------------------------------------------------------------------------

        if (is_null($person = $application->people()->first())) {
            $person = $application->people()->create([
                'kind_id' => self::INDIVIDUAL_PEOPLE_RESOURCE_KIND,
            ]);
        }

        $person->update([
            'first_name' => $lead->person_1_first_name,
            'last_name' => $lead->person_1_last_name,
            'email' => $lead->person_1_email,
            'mobile_phone' => $lead->person_1_mobile,
            'other_phone' => $lead->person_1_other_phone,
        ]);

        // * Update Business --------------------------------------------------------------------------------

        if (in_array($applicationType, self::APP_TYPES_FOR_BUSINESS_APPLICANTS)) {
            $business = $application->businesses()->first();
            $businessCompany = null;

            if ($applicationType == 'CommercialTrustCompanyTrustee') {
                $business = $application->businesses()->where('kind_id', self::TRUST_BUSINESSES_RESOURCE_KIND)->first();
                $businessCompany = $application->businesses()->where('kind_id', self::COMPANY_BUSINESSES_RESOURCE_KIND)->first();
            }

            $business->update([
                'abn_number' => $lead->business_1_abn_number,
                'gst_registered' => $lead->business_1_gst_registered,
            ]);

            match ($applicationType) {
                'CommercialCompany' => TemplateHelpers::relateParts($application, $lead->person_1_part, $business, $person),
                'CommercialPartnership' => TemplateHelpers::relateParts($application, self::PARTNER_PARTS_RESOURCE_KIND, $business, $person),
                'CommercialTrustIndividualTrustee' => TemplateHelpers::relateParts($application, self::TRUSTEE_PARTS_RESOURCE_KIND, $business, $person),
                'CommercialTrustCompanyTrustee' => TemplateHelpers::relateParts($application, $lead->person_1_part, $businessCompany, $person),
                default => null
            };
        }

        // * Conditionally Create Occupancy/Address ------------------------------------------------------------

        if ($this->hasLeadAddressFields($lead)) {
            $address = $application->addresses()->create(
                collect(self::LEAD_ADDRESS_FIELDS)->mapWithKeys(fn (string $field, string $leadField) => [
                    $field => $lead->{$leadField},
                ])->all()
            );

            $occupancy = $application->occupancies()->create([
                'occupancy_situation' => 'Current',
            ]);

            $person->occupancies()->save($occupancy);
            $address->occupancies()->save($occupancy);
        }

        // * Conditionally Create Purchase ------------------------------------------------------------
        $kind = Kind::firstWhere([
            'id' => $lead->purchase_1_kind,
            'resource' => 'purchases',
        ]);

        if ($this->hasLeadPurchaseFields($lead, $kind)) {
            $application->purchases()->create([
                'kind_id' => $lead->purchase_1_kind,
                ...collect(self::LEAD_PURCHASE_FIELDS)->mapWithKeys(fn (string $field, string $leadField) => [
                    $field => $lead->{$leadField},
                ])->all(),
            ]);
        }

        $lead->update(['expanded' => 1]);

        event(new Expand($lead));
    }

    /**
     * Checks if the required lead fields (based on application type) are met to expand to a full app.
     */
    private function ensureSufficientLeadData(string $applicationType, Lead $lead): void
    {
        $missing = collect(self::LEAD_REQUIRED_FIELDS)
            ->when(
                in_array($applicationType, [
                    'CommercialCompany',
                    'CommercialTrustCompanyTrustee',
                ]),
                fn (Collection $fields) => $fields->push('person_1_part')
            )
            ->mapWithKeys(fn (string $field) => [$field => str_replace('_', '-', $field)])
            ->filter(fn ($_, string $field) => blank($lead->{$field}));

        if ($missing->isNotEmpty()) {
            Log::info('Unable to expand lead `{lead}`: Missing required field(s) `{field}`.', [
                'lead' => $lead->id,
                'field' => $missing->values()->implode(', '),
            ]);

            abort(400, "Expansion failed. Lead data insufficient. (Missing required field: {$missing->values()->implode(', ')})");
        }
    }

    private function hasLeadAddressFields($lead)
    {
        return $this->checkAvailableFields(self::LEAD_ADDRESS_FIELDS, $lead) == count(self::LEAD_ADDRESS_FIELDS);
    }

    private function hasLeadPurchaseFields($lead, $kind)
    {
        return $this->checkAvailableFields(self::LEAD_PURCHASE_FIELDS, $lead) > 0 && ! empty($kind);
    }

    /**
     * Determine the number of fields that are filled on the lead model.
     *
     * @param  array<array-key, mixed>  $attributes
     */
    private function checkAvailableFields(array $attributes, Lead $lead): int
    {
        return collect($attributes)->filter(fn ($_, string $field) => filled($lead->{$field}))->count();
    }

    /**
     * Retrieves the application record through the lead record.
     */
    private function getApplicationThroughLead(Lead $lead): Application
    {
        if (! $application = $lead->application()->first()) {
            Log::info('Unable to expand lead `{lead}`: No application associated.', [
                'lead' => $lead->id,
            ]);

            abort(400, "Application for lead `{$lead->id}` does not exist.");
        }

        return $application;
    }

    private function sanitiseApplicationType(?ApplicationType $applicationType): string
    {
        return Str::of((string) $applicationType)
            ->replace(' - ', '')
            ->replace(' ', '')
            ->whenContains('CommercialPAYGChattelMortgage', fn () => Str::of('CommercialPaygChattelMortgage'))
            ->toString();
    }
}
