<?php

namespace App\Nodifi\Services;

use App\Events\Application\Converted;
use App\Http\Helpers\Business\TemplateHelpers;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\CalculationEngine;
use App\Nodifi\Service;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AppConvertService extends Service
{
    protected const PART_KIND_IDS_TO_REMOVE = [
        '3-2', // Applicant
        '3-6', // Non-Borrowing Spouse
        '3-7', // Partner
        '3-13', // Trustee
    ];

    protected const APPLICANT_PART_KIND_ID = '3-2';

    protected const NON_BORROWING_SPOUSE_PART_KIND_ID = '3-6';

    protected const TRUSTEE_PART_KIND_ID = '3-13';

    protected $name = 'convert';

    protected $applicant_1_id;

    protected $applicant_2_id;

    protected $application_id;

    protected $application_type;

    protected $non_borrowing_spouse_1_id;

    protected $trustee_1_id;

    public function runService()
    {
        $this->validate();

        $this->setClassVars();

        $this->convert();
    }

    private function validate()
    {
        $validator = Validator::make($this->data('data'), array_merge([
            'application-id' => [
                'required',
                Rule::exists(Application::class, 'id'),
            ],
            'applicant-1-id' => [
                'required',
            ],
            'loan-type' => [
                'required',
                'rule' => 'in:'.implode(',', config('values.loan_types')),
            ],
            'application-type' => [
                'required',
                'rule' => 'in:'.implode(',', config('values.application_types')),
            ],
            'non-borrowing-spouse-1-id' => [
                'required_if:application-type,Consumer - Individual - Non Borrowing Spouse',
                Rule::exists(Person::class, 'id'),
            ],
            'applicant-2-id' => [
                'required_if:application-type,Consumer - Joint',
                Rule::exists(Person::class, 'id'),
            ],
        ], $this->trusteeRule()));

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
    }

    private function trusteeRule(): array
    {
        if ($this->data('data.application-type') == 'Commercial - Trust - Individual Trustee') {
            return [
                'trustee-1-id' => [
                    'required',
                    Rule::exists(Person::class, 'id'),
                ],
            ];
        }

        if ($this->data('data.application-type') == 'Commercial - Trust - Company Trustee') {
            return [
                'trustee-1-id' => [
                    'required',
                    Rule::exists(Business::class, 'id'),
                ],
            ];
        }

        return [];
    }

    private function setClassVars()
    {
        $data = $this->data();
        $data = $data['data'] ?? $data;

        foreach ($data as $key => $value) {
            $key = str_replace('-', '_', $key);

            $this->$key = $value;
        }
    }

    private function convert()
    {
        $app = Resources::getClass('applications')::where('id', $this->application_id)->first();

        if (! $app->accessible('update')) {
            abort(403, 'You have no access to this application.');
        }

        $this->dismantle($app);

        if ($app->loan()->exists()) {
            $loan = $app->loan()->first();
            switch ($this->application_type) {
                case 'Consumer - Individual':
                case 'Consumer - Joint':
                case 'Consumer - Individual - Non Borrowing Spouse':
                    $loan->kind_id = '2-5'; // Individual
                    $loan->finance_for_business_purposes = 'No';
                    $loan->loan_type = $this->data('data.loan-type') ?? null;
                    break;
                case 'Commercial - Company':
                    $loan->kind_id = '2-2'; // Company
                    $loan->finance_for_business_purposes = 'Yes';
                    $loan->loan_type = $this->data('data.loan-type') ?? null;
                    break;
                case 'Commercial - Partnership':
                    $loan->kind_id = '2-3'; // Partnership
                    $loan->finance_for_business_purposes = 'Yes';
                    $loan->loan_type = $this->data('data.loan-type') ?? null;
                    break;
                case 'Commercial - Trust - Individual Trustee':
                case 'Commercial - Trust - Company Trustee':
                    $loan->kind_id = '2-4'; // Trust
                    $loan->finance_for_business_purposes = 'Yes';
                    $loan->loan_type = $this->data('data.loan-type') ?? null;
                    break;
                case 'Commercial - Sole Trader':
                    $loan->kind_id = '2-6'; // Sole Trader
                    $loan->finance_for_business_purposes = 'Yes';
                    $loan->loan_type = $this->data('data.loan-type') ?? null;
                    break;
                case 'Commercial - PAYG Chattel Mortgage':
                    $loan->kind_id = '2-5'; // Individual
                    $loan->finance_for_business_purposes = 'Yes';
                    $loan->loan_type = $this->data('data.loan-type') ?? null;
                    break;
            }
            $loan->save();
        }

        switch ($this->application_type) {
            case 'Consumer - Individual':
            case 'Commercial - Sole Trader':
            case 'Commercial - PAYG Chattel Mortgage':
                $people = $app->people()->get();
                $person = $people->where('id', $this->applicant_1_id)->first();
                TemplateHelpers::relateParts($app, self::APPLICANT_PART_KIND_ID, $loan, $person, ['priority' => 1], 'people');
                break;
            case 'Consumer - Joint':
                $people = $app->people()->get();
                $primary_applicant = $people->where('id', $this->applicant_1_id)->first();
                TemplateHelpers::relateParts($app, self::APPLICANT_PART_KIND_ID, $loan, $primary_applicant, ['priority' => 1], 'people');
                $secondary_applicant = $people->where('id', $this->applicant_2_id)->first();
                TemplateHelpers::relateParts($app, self::APPLICANT_PART_KIND_ID, $loan, $secondary_applicant, ['priority' => 2], 'people');
                break;
            case 'Consumer - Individual - Non Borrowing Spouse':
                $people = $app->people()->get();
                $primary_applicant = $people->where('id', $this->applicant_1_id)->first();
                TemplateHelpers::relateParts($app, self::APPLICANT_PART_KIND_ID, $loan, $primary_applicant, ['priority' => 1], 'people');
                $secondary_applicant = $people->where('id', $this->non_borrowing_spouse_1_id)->first();
                TemplateHelpers::relateParts($app, self::NON_BORROWING_SPOUSE_PART_KIND_ID, $loan, $secondary_applicant, ['priority' => 2], 'people');
                break;
            case 'Commercial - Company':
                $businesses = $app->businesses()->get();
                $business = $businesses->where('id', $this->applicant_1_id)->first();
                TemplateHelpers::relateParts($app, self::APPLICANT_PART_KIND_ID, $loan, $business, ['priority' => 1], 'business');
                break;
            case 'Commercial - Partnership':
                $businesses = $app->businesses()->get();
                $business = $businesses->where('id', $this->applicant_1_id)->first();
                TemplateHelpers::relateParts($app, self::APPLICANT_PART_KIND_ID, $loan, $business, ['priority' => 1], 'business');
                break;
            case 'Commercial - Trust - Individual Trustee':
                $businesses = $app->businesses()->get();
                $people = $app->people()->get();
                $business = $businesses->where('id', $this->applicant_1_id)->first();
                TemplateHelpers::relateParts($app, self::APPLICANT_PART_KIND_ID, $loan, $business, ['priority' => 1], 'business');
                $trustee = $people->where('id', $this->trustee_1_id)->first();
                TemplateHelpers::relateParts($app, self::TRUSTEE_PART_KIND_ID, $business, $trustee);
                break;
            case 'Commercial - Trust - Company Trustee':
                $businesses = $app->businesses()->get();
                $business = $businesses->where('id', $this->applicant_1_id)->first();
                TemplateHelpers::relateParts($app, self::APPLICANT_PART_KIND_ID, $loan, $business, ['priority' => 1], 'business');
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
        $parts = $app->parts();

        if ($parts->exists()) {
            foreach ($parts->get() as $part) {
                $part->delete();
            }
        }

        if ($this->data('data.loan-type') == 'Unsecured') {
            if ($app->purchases()->exists()) {
                foreach ($app->purchases as $key => $purchase) {
                    $purchase->delete();
                }
            }

            if ($app->stepStatuses->isNotEmpty()) {
                $flowStepStatus = $app->stepStatuses()->first();
                $flowStepStatus->value = 'pristine';
                $flowStepStatus->save();
            }
        }
    }

    private function calculate($app)
    {
        CalculationEngine::calculateValuesInApplication($app);
    }
}
