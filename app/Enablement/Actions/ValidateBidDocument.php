<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Enablement\Rules\Ruleset;
use App\Enums\LoanTerm;
use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\Settlement;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\PartTree\PartTree;
use Validator;

class ValidateBidDocument
{
    public function __construct(private GetBrokerDetails $getBrokerDetails) {}

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    public function __invoke(Application $application): void
    {
        /** @var \App\Models\Application\Loan $loan */
        $loan = $application->loan()->firstOrFail();
        $secondaryLender = $application->bid?->alternative_lender;
        $bid = $application->bid;

        $data = [
            'applicationParties' => PartTree::make($application)
                ->people()
                ->filter(fn (Person $person) => $person->isPrimaryApplicant() || $person->isSecondaryPerson())
                ->map(fn (Person $person) => [
                    'firstname' => $person->first_name,
                    'lastname' => $person->last_name,
                    'dateOfBirth' => $person->date_of_birth,
                    'email' => $person->email,
                    'currentAddress' => $person->current_address,
                ])->toArray(),
            'broker' => $this->getBrokerDetails->__invoke($application)->toArray(),
            'preferencesAndPriorities' => [
                'preferences' => [
                    'preferredLoanAmount' => filled($loan->requested_required_loan_amount)
                        ? Money::make($loan->requested_required_loan_amount)
                        : null,
                    'preferredBalloon' => filled($loan->requested_balloon)
                        ? Money::make($loan->requested_balloon)
                        : null,
                    'personalLoanReason' => PersonalLoanReason::tryFromNull($loan->personal_loan_reason),
                    'preferredTerm' => LoanTerm::tryFromNull($loan->requested_term_months),
                    'preferredSettlement' => Settlement::tryFromNull($bid?->client_settlement),
                    'preferredPayment' => filled($loan->budgeted_payment_amount)
                        ? Money::make($loan->budgeted_payment_amount)
                        : null,
                    'preferredFrequency' => Frequency::tryFromNull($loan->requested_payment_frequency),
                    'additionalPayments' => YesNo::tryFromNull($bid?->client_additional_payments)?->toBoolean(),
                    'preferredLender' => $bid?->client_lender_preference ?: '',
                    'lenderReason' => $bid?->why_this_lender ?: '',
                ],
                'priorities' => [
                    'customerPriorities' => $bid?->customer_priorities?->toArray() ?: [],
                    'otherCustomerPriorities' => $bid?->other_priorities ?: '',
                ],
            ],
            'primaryLender' => [
                'lender' => [
                    'name' => $loan->actualLender?->name,
                ],
                'requiredAmount' => Money::make($loan->actual_required_loan_amount),
                'monthlyRepayment' => $loan->actual_monthly_payments ?? 0,
                'loanTerm' => $loan->actual_term_months,
                'loanRate' => $loan->actual_customer_rate,
                'baseRate' => $loan->actual_base_rate,
            ],
            'loan' => [
                'appLoanType' => $loan->getAppLoanType()->value,
                'establishmentFee' => Money::make($loan->actual_bank_fees),
                'riskFee' => Money::make($loan->actual_risk_fee),
                'ppsrFee' => Money::make($loan->actual_ppsr_fee),
                'originationFee' => Money::make($loan->actual_broker_fee),
            ],
            'secondaryLender' => [
                'lender' => [
                    'name' => Lender::firstWhere('name', $secondaryLender?->lender_name)?->name,
                ],
                'loanTerm' => LoanTerm::tryFromNull((int) $secondaryLender?->loan_term),
                'baseRate' => $secondaryLender?->base_rate,
                'monthlyRepayment' => $secondaryLender?->monthly_payment ?? 0,
            ],
            'recommendationReasons' => [
                'cost' => $bid?->recommendation_cost ?? '',
                'customerStatedPriorities' => $bid?->recommendation_priorities ?? '',
                'customerStatedNeedsAndObjectives' => $bid?->recommendation_needs_objectives ?? '',
                'customerPersonalCircumstances' => $bid?->recommendation_circumstances ?? '',
                'otherRationaleOrComments' => $bid?->recommendation_other ?? '',
                'meetsTargetMarketDetermination' => YesNo::tryFromNull($bid?->tmd_client_fit)?->toBoolean(),
                'whyCustomerDoesNotMeetTargetMarket' => $bid?->tmd_client_recommendation_reason_other ?? '',
                'hasChangingCircumstances' => $bid?->has_changing_circumstances,
                'changingCircumstancesDetails' => $bid?->changing_circumstances_details ?? '',
                'payingReferralFees' => $bid?->referral_fee_payment,
                'referralPartnerName' => $bid?->referral_partner_name ?? '',
                'referralFeeEstimate' => $bid?->referral_fee_estimate ?? '',
                'referralFeeMethod' => $bid?->referral_fee_method ?? ReferralHubFeeType::FlatFee,
                'secondaryLenderReason' => $bid?->alternative_summary ?? '',
            ],
            'liabilityPaymentFrequencies' => $application
                ->liabilities
                ->flatMap->expenses
                ->map->payment_frequency
                ->all(),
        ];

        Validator::make($data, Ruleset::bid())->validate();
    }
}
