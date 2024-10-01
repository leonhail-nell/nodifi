<?php

namespace App\Nodifi\Services;

use App\Events\Application\Converted;
use App\Http\Helpers\Business\TemplateHelpers;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Models\Flex\FlowStatus;
use App\Models\Flex\StepStatus;
use App\Nodifi\CalculationEngine;
use App\Nodifi\Enum\FlowStepValue;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Service;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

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

    public function runService()
    {
        $this->validate();

        $this->convert();
    }

    private function validate()
    {
        Validator::validate($this->data('data'), array_merge([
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
                Rule::exists(Person::class, 'id')->where('application_id', $this->data('data.application-id')),
            ],
            'applicant-2-id' => [
                'required_if:application-type,Consumer - Joint',
                Rule::exists(Person::class, 'id')->where('application_id', $this->data('data.application-id')),
            ],
        ], $this->trusteeRule()));
    }

    private function trusteeRule(): array
    {
        if ($this->data('data.application-type') == 'Commercial - Trust - Individual Trustee') {
            return [
                'trustee-1-id' => [
                    'required',
                    Rule::exists(Person::class, 'id')->where('application_id', $this->data('data.application-id')),
                ],
            ];
        }

        if ($this->data('data.application-type') == 'Commercial - Trust - Company Trustee') {
            return [
                'trustee-1-id' => [
                    'required',
                    Rule::exists(Business::class, 'id')->where('application_id', $this->data('data.application-id')),
                ],
            ];
        }

        return [];
    }

    private function convert(): void
    {
        $application = Application::query()
            ->with('loan', 'people', 'businesses.parentParts', 'parts', 'purchases', 'stepStatuses')
            ->find($this->data('data.application-id'));

        if (! $application->accessible('update')) {
            abort(403, 'You have no access to this application.');
        }
        $this->dismantle($application);

        if ($application->loan) {
            $this->updateApplicationLoan($application->loan);
        }

        $this->updateApplicationApplicants($application, $application->loan);

        $application->forceFill([
            'type' => ApplicationType::from($this->data('data.application-type')),
        ])->save();

        $this->calculate($application);

        $this->resetStepStatuses($application);

        $application->people->each(function ($person) {
            if ($person->privacyDisclosures->filter->isCurrent()->isNotEmpty()) {
                $person->privacyDisclosure->void();
            }
        });

        event(new Converted($application));
    }

    private function dismantle(Application $application)
    {
        // Remove all application parts
        $application->parts()->delete();

        // Unsecured loans don't have purchases attached
        if ($this->data('data.loan-type') == LoanType::unsecured()->value) {
            $application->purchases()->delete();

            $application->stepStatuses->first()?->update(['value' => 'pristine']);
        }
    }

    private function calculate(Application $application): void
    {
        CalculationEngine::calculateValuesInApplication($application);
    }

    private function updateApplicationLoan(Loan $loan): void
    {
        $loan->loan_type = $this->data('data.loan-type');
        $type = $this->data('data.application-type');

        switch (true) {
            case in_array($type, [
                ApplicationType::consumerIndividual(),
                ApplicationType::consumerJoint(),
                ApplicationType::consumerIndividualNonBorrowingSpouse(),
            ]):
                $loan->kind_id = '2-5'; // Individual
                $loan->finance_for_business_purposes = 'No';

                break;

            case in_array($type, [
                ApplicationType::commercialCompany(),
            ]):
                $loan->kind_id = '2-2'; // Company
                $loan->finance_for_business_purposes = 'Yes';

                break;

            case in_array($type, [
                ApplicationType::commercialPartnership(),
            ]):
                $loan->kind_id = '2-3'; // Partnership
                $loan->finance_for_business_purposes = 'Yes';

                break;

            case in_array($type, [
                ApplicationType::commercialTrustIndividualTrustee(),
                ApplicationType::commercialTrustCompanyTrustee(),
            ]):
                $loan->kind_id = '2-4'; // Trust
                $loan->finance_for_business_purposes = 'Yes';

                break;

            case in_array($type, [
                ApplicationType::commercialPAYGChattelMortgage(),
            ]):
                $loan->kind_id = '2-5'; // Individual
                $loan->finance_for_business_purposes = 'Yes';

                break;

            case in_array($type, [
                ApplicationType::commercialSoleTrader(),
            ]):
                $loan->kind_id = '2-6'; // Sole Trader
                $loan->finance_for_business_purposes = 'Yes';

                break;
        }

        if (! LoanType::tryFrom($loan->loan_type)?->equals(LoanType::unsecured())) {
            $loan->personal_loan_reason = null;
        }

        $loan->save();
    }

    private function updateApplicationApplicants(Application $application, ?Loan $loan)
    {
        $type = $this->data('data.application-type');

        switch (true) {
            case in_array($type, [
                ApplicationType::consumerIndividual(),
                ApplicationType::commercialSoleTrader(),
                ApplicationType::commercialPAYGChattelMortgage(),
            ]):
                $person = $application->people->firstWhere('id', $this->data('data.applicant-1-id'));
                TemplateHelpers::relateParts($application, self::APPLICANT_PART_KIND_ID, $loan, $person, ['priority' => 1], 'people');

                break;

            case in_array($type, [
                ApplicationType::consumerJoint(),
            ]):
                $primaryApplicant = $application->people->firstWhere('id', $this->data('data.applicant-1-id'));
                TemplateHelpers::relateParts($application, self::APPLICANT_PART_KIND_ID, $loan, $primaryApplicant, ['priority' => 1], 'people');

                $secondaryApplicant = $application->people->firstWhere('id', $this->data('data.applicant-2-id'));
                TemplateHelpers::relateParts($application, self::APPLICANT_PART_KIND_ID, $loan, $secondaryApplicant, ['priority' => 2], 'people');

                break;

            case in_array($type, [
                ApplicationType::consumerIndividualNonBorrowingSpouse(),
            ]):
                $primaryApplicant = $application->people->firstWhere('id', $this->data('data.applicant-1-id'));
                TemplateHelpers::relateParts($application, self::APPLICANT_PART_KIND_ID, $loan, $primaryApplicant, ['priority' => 1], 'people');

                $secondaryApplicant = $application->people->firstWhere('id', $this->data('data.non-borrowing-spouse-1-id'));
                TemplateHelpers::relateParts($application, self::NON_BORROWING_SPOUSE_PART_KIND_ID, $loan, $secondaryApplicant, ['priority' => 2], 'people');

                break;

            case in_array($type, [
                ApplicationType::commercialCompany(),
            ]):
                $business = $application->businesses->firstWhere('id', $this->data('data.applicant-1-id'));
                TemplateHelpers::relateParts($application, self::APPLICANT_PART_KIND_ID, $loan, $business, ['priority' => 1], 'business');

                break;

            case in_array($type, [
                ApplicationType::commercialPartnership(),
            ]):
                $business = $application->businesses->firstWhere('id', $this->data('data.applicant-1-id'));
                TemplateHelpers::relateParts($application, self::APPLICANT_PART_KIND_ID, $loan, $business, ['priority' => 1], 'business');

                break;

            case in_array($type, [
                ApplicationType::commercialTrustIndividualTrustee(),
            ]):
                $business = $application->businesses->firstWhere('id', $this->data('data.applicant-1-id'));
                TemplateHelpers::relateParts($application, self::APPLICANT_PART_KIND_ID, $loan, $business, ['priority' => 1], 'business');

                $trustee = $application->people->firstWhere('id', $this->data('data.trustee-1-id'));
                TemplateHelpers::relateParts($application, self::TRUSTEE_PART_KIND_ID, $business, $trustee);

                break;

            case in_array($type, [
                ApplicationType::commercialTrustCompanyTrustee(),
            ]):
                $business = $application->businesses->firstWhere('id', $this->data('data.applicant-1-id'));
                TemplateHelpers::relateParts($application, self::APPLICANT_PART_KIND_ID, $loan, $business, ['priority' => 1], 'business');

                $trustee = $application->businesses->firstWhere('id', $this->data('data.trustee-1-id'));
                TemplateHelpers::relateParts($application, self::TRUSTEE_PART_KIND_ID, $business, $trustee);

                break;
        }
    }

    private function resetStepStatuses($application): void
    {
        $application->flowStatuses
            ->each(function (FlowStatus $flowStatus) {
                $flowStatus->stepStatuses?->each(function (StepStatus $step) {
                    if (FlowStepValue::tryFrom($step->value)?->equals(FlowStepValue::valid())) {
                        $step->update([
                            'value' => (string) FlowStepValue::pristine(),
                        ]);
                    }
                });
            });
    }
}
