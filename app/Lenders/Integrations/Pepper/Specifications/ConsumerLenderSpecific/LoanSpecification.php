<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Specifications\ConsumerLenderSpecific;

use App\Enums\TermSlug;
use App\Models\Application\Application;
use App\Nodifi\Support\Specifications\ValidatorSpecification;

class LoanSpecification extends ValidatorSpecification
{
    public function __construct(private Application $application) {}

    public function rules(): array
    {
        return [
            'Lender Notes' => [
                'nullable',
                'string',
                'max:10000',
            ],
            'Bank Account Name' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-zA-Z\d.\'()&\s\-\/]*$/',
            ],
            'Bank Account Number' => [
                'nullable',
                'string',
                'max:9',
                'regex:/^(\d{1,9}){0,1}$/',
            ],
            'Bank Account BSB' => [
                'nullable',
                'string',
                'max:7',
                'regex:/^(\d{3}-\d{3}){0,1}$/',
            ],
            'Submission Target' => [
                'required',
            ],
            'Broker Declaration' => [
                'required',
                'accepted',
            ],
            'No Financed Policies' => [
                'accepted',
            ],
            'Risk Tier' => [
                'required',
            ],
        ];
    }

    public function data(): array
    {
        return [
            'Lender Notes' => $this->application->loan?->submission_comments,
            'Bank Account Name' => $this->application->loan?->bank_account_name,
            'Bank Account Number' => $this->application->loan?->bank_account_number,
            'Bank Account BSB' => $this->application->loan?->bank_bsb_number,
            'Submission Target' => $this->application->loan?->lender?->pepper->submissionRequired,
            'Broker Declaration' => $this
                ->application
                ->commitments
                ->contains->hasTerm(TermSlug::PepperBrokerDeclaration001),
            'No Financed Policies' => (! $this->application->loan?->lender->pepper->submissionRequired)
                || $this->application->policies->doesntContain(fn ($policy) => $policy->is_financed),
            'Risk Tier' => $this->application->loan?->lender_pepper_risk_tier,
        ];
    }

    public function attributes(): array
    {
        return [
            'Bank Account BSB' => 'bank account BSB',
        ];
    }

    public function messages(): array
    {
        return [
            'Bank Account Name' => [
                'regex' => 'The :attribute must not contain special characters.',
            ],
            'Bank Account Number' => [
                'regex' => 'The :attribute must only contain numbers.',
            ],
            'Bank Account BSB' => [
                'regex' => 'The :attribute must be in the format "123-456".',
            ],
            'No Financed Policies' => [
                'accepted' => 'This application must be submitted as a Draft as it has financed policies. They will need to be entered manually in the Pepper lender portal before submission to Credit.',
            ],
        ];
    }
}
