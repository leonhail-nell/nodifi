<?php

namespace App\Nodifi\Services;

use App\Nodifi\CalculationEngine;
use App\Http\Helpers\Business\TemplateHelpers;
use App\Http\Helpers\JsonApi\Resources;
use App\Events\Application\Converted;
use App\Nodifi\Service;

class AppConvertService extends Service
{
    protected $name = 'convert';

    protected const PART_KIND_IDS_TO_REMOVE = [
        '3-2', // Applicant
        '3-6', // Non-Borrowing Spouse
        '3-7', // Partner
        '3-13' // Trustee
    ];

    protected const APPLICANT_PART_KIND_ID = '3-2';
    protected const NON_BORROWING_SPOUSE_PART_KIND_ID = '3-6';
    protected const TRUSTEE_PART_KIND_ID = '3-13';

    public function runService()
    {
        $this->setClassVars();

        $this->convert();
    }

    private function setClassVars()
    {
        $data = $this->data();
        $data = $data['data'] ?? $data;

        foreach($data as $key => $value)
        {
            $key = str_replace('-', '_', $key);

            $this->$key = $value;
        }
    }

    private function convert()
    {
        $app = Resources::getClass('applications')::where('id', $this->application_id)->first();

        if ( !$app->accessible('update') )
        {
            abort(403, "You have no access to this application.");
        }

        $this->dismantle($app);

        if ($app->loan()->exists()) {
            $loan = $app->loan()->first();
            switch ($this->to) {
                case 'consumer-individual' :
                case 'consumer-joint' :
                case 'consumer-individual-non-borrowing-spouse' :
                    $loan->kind_id = '2-5'; // Individual
                    $loan->finance_for_business_purposes = 'No';
                break;
                case 'commercial-company' :
                    $loan->kind_id = '2-2'; // Company
                    $loan->finance_for_business_purposes = 'Yes';
                break;
                case 'commercial-partnership' :
                    $loan->kind_id = '2-3'; // Partnership
                    $loan->finance_for_business_purposes = 'Yes';
                break;
                case 'commercial-trust-individual-trustee' :
                case 'commercial-trust-company-trustee' :
                    $loan->kind_id = '2-4'; // Trust
                    $loan->finance_for_business_purposes = 'Yes';
                break;
                case 'commercial-sole-trader' :
                    $loan->kind_id = '2-6'; // Sole Trader
                    $loan->finance_for_business_purposes = 'Yes';
                break;
                case 'commercial-payg-chattel-mortgage' :
                    $loan->kind_id = '2-5'; // Individual
                    $loan->finance_for_business_purposes = 'Yes';
                break;
            }
            $loan->save();
        }

        switch ($this->to) {
            case 'consumer-individual' :
            case 'commercial-sole-trader' :
            case 'commercial-payg-chattel-mortgage' :
                $people = $app->people()->get();
                $person = $people->where('id', $this->applicant_1_id)->first();
                TemplateHelpers::relateParts($app, self::APPLICANT_PART_KIND_ID, $loan, $person, ['priority' => 1]);
            break;
            case 'consumer-joint' :
                $people = $app->people()->get();
                $primary_applicant = $people->where('id', $this->applicant_1_id)->first();
                TemplateHelpers::relateParts($app, self::APPLICANT_PART_KIND_ID, $loan, $primary_applicant, ['priority' => 1]);
                $secondary_applicant = $people->where('id', $this->applicant_2_id)->first();
                TemplateHelpers::relateParts($app, self::APPLICANT_PART_KIND_ID, $loan, $secondary_applicant, ['priority' => 2]);
            break;
            case 'consumer-individual-non-borrowing-spouse' :
                $people = $app->people()->get();
                $primary_applicant = $people->where('id', $this->applicant_1_id)->first();
                TemplateHelpers::relateParts($app, self::APPLICANT_PART_KIND_ID, $loan, $primary_applicant, ['priority' => 1]);
                $secondary_applicant = $people->where('id', $this->non_borrowing_spouse_1_id)->first();
                TemplateHelpers::relateParts($app, self::NON_BORROWING_SPOUSE_PART_KIND_ID, $loan, $secondary_applicant, ['priority' => 2]);
            break;
            case 'commercial-company' :
                $businesses = $app->businesses()->get();
                $business = $businesses->where('id', $this->applicant_1_id)->first();
                TemplateHelpers::relateParts($app, self::APPLICANT_PART_KIND_ID, $loan, $business, ['priority' => 1]);
            break;
            case 'commercial-partnership' :
                $businesses = $app->businesses()->get();
                $business = $businesses->where('id', $this->applicant_1_id)->first();
                TemplateHelpers::relateParts($app, self::APPLICANT_PART_KIND_ID, $loan, $business, ['priority' => 1]);
            break;
            case 'commercial-trust-individual-trustee' :
                $businesses = $app->businesses()->get();
                $people = $app->people()->get();
                $business = $businesses->where('id', $this->applicant_1_id)->first();
                TemplateHelpers::relateParts($app, self::APPLICANT_PART_KIND_ID, $loan, $business, ['priority' => 1]);
                $trustee = $people->where('id', $this->trustee_1_id)->first();
                TemplateHelpers::relateParts($app, self::TRUSTEE_PART_KIND_ID, $business, $trustee);
            break;
            case 'commercial-trust-company-trustee' :
                $businesses = $app->businesses()->get();
                $business = $businesses->where('id', $this->applicant_1_id)->first();
                TemplateHelpers::relateParts($app, self::APPLICANT_PART_KIND_ID, $loan, $business, ['priority' => 1]);
                $trustee = $business->where('id', $this->trustee_1_id)->first();
                TemplateHelpers::relateParts($app, self::TRUSTEE_PART_KIND_ID, $business, $trustee);
            break;
        }

        $this->calculate($app);
        
        event(new Converted($app));
    }

    /*
    Delete all parts that are of the following kinds:

		- Applicant
		- Non-Borrowing Spouse
		- Partner
		- Trustee

	We're basically dismantling any top-level applicant, partnership or trust structures. We don't dismantle companies as the entire company entity can be reassigned to a new role with all its sub structure in tact.
	*/
    private function dismantle($app)
    {
        $parts = $app->parts()->whereIn('kind_id', self::PART_KIND_IDS_TO_REMOVE);

        if ($parts->exists()) {
            foreach ($parts->get() as $part) {
                $part->delete();
            }
        }
    }

    private function calculate($app)
    {
        CalculationEngine::calculateValuesInApplication($app);
    }
}