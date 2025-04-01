<?php

declare(strict_types=1);

namespace App\Enablement\Rules;

use App\Nodifi\Enum\Values\AppLoanType;
use Closure;

class Ruleset
{
    public static function privacy(string $prefix = '')
    {
        return [
            'companyLegalEntityName' => 'required',
            'companyAbn' => 'required',
            'companyFullAddress' => 'required',
            'customerPhone' => 'required',
            'customerName' => 'required',
        ];
    }

    public static function creditGuide(): array
    {
        return [
            'customerName' => 'required',
            'creditRepName' => [
                'required_if_accepted:partnerIsCreditRep,userIsCreditRep',
            ],
            'creditRepAbn' => [
                'required_if_accepted:partnerIsCreditRep,userIsCreditRep',
            ],
            'creditRepCrn' => [
                'required_if_accepted:partnerIsCreditRep,userIsCreditRep',
            ],
            'creditRepPhone' => [
                'required_if_accepted:partnerIsCreditRep,userIsCreditRep',
            ],
            'creditRepAddressLine1' => [
                'required_if_accepted:partnerIsCreditRep,userIsCreditRep',
            ],
            'creditRepAddressLine2' => [
                'required_if_accepted:partnerIsCreditRep,userIsCreditRep',
            ],
            'creditRepEmployeeName' => [
                'required_if_accepted:userIsCreditRep',
            ],
            'creditRepEmployeeCrn' => [
                'required_if_accepted:userIsCreditRep',
            ],
            'creditRepEmployeePhone' => [
                'required_if_accepted:userIsCreditRep',
            ],
            'creditRepEmployeeEmail' => [
                'required_if_accepted:userIsCreditRep',
            ],
            'creditRepLender1' => [
                'required_if_accepted:userIsCreditRep',
            ],
            'creditRepLender2' => [
                'required_if_accepted:userIsCreditRep',
            ],
            'creditRepLender3' => [
                'required_if_accepted:userIsCreditRep',
            ],
            'creditRepLender4' => [
                'required_if_accepted:userIsCreditRep',
            ],
            'creditRepLender5' => [
                'required_if_accepted:userIsCreditRep',
            ],
            'creditRepLender6' => [
                'required_if_accepted:userIsCreditRep',
            ],
        ];
    }

    public static function creditProposalDisclosure()
    {
        return [
            'currentDate' => [
                'required',
            ],

            'licenseeName' => [
                'required',
            ],
            'licenseeAbn' => [
                'required',
            ],
            'licenseeAcl' => [
                'required',
            ],
            'licenseePhone' => [
                'required',
            ],
            'licenseeAddress' => [
                'required',
            ],
            'partnerName' => [
                'required',
            ],
            'partnerCrn' => [
                'required_if_accepted:isOrgCreditRep',
            ],
            'partnerAddressLine1' => [
                'required',
            ],
            'partnerAbn' => [
                'required',
            ],
            'partnerPhone' => [
                'required',
            ],

            'creditRepName' => [
                'required',
            ],
            'creditRepCrn' => [
                'required_if_accepted:isCreditRep',
            ],
            'creditRepEmail' => [
                'required',
            ],
            'creditRepPhone' => [
                'required',
            ],

            'applicants' => [
                'required',
            ],
            'applicants.*.name' => [
                'required',
            ],
            'applicants.*.email' => [
                'required',
            ],

            'financier' => [
                'required',
            ],
            'financedAmount' => [
                'required',
            ],
            'financeTerm' => [
                'required',
            ],
            'monthlyRepayment' => [
                'required',
                'numeric',
                'min:1',
            ],
            'originationFee' => [
                'required',
            ],
            'establishmentFee' => [
                'required',
            ],
            'riskFee' => [
                'required',
            ],
            'ppsrFee' => [
                'required',
            ],
            'totalBankFees' => [
                'required',
            ],

            'referralPayment' => [
                'required',
            ],
            'referralPartner' => [
                'required_if_accepted:referralPayment',
            ],
            'feeEstimate' => [
                'required_with:referralPartner',
            ],
        ];
    }

    public static function bid()
    {
        return [
            'applicationParties' => [
                'required',
            ],
            'applicationParties.*.firstname' => [
                'required',
            ],
            'applicationParties.*.lastname' => [
                'required',
            ],
            'applicationParties.*.dateOfBirth' => [
                'required',
            ],
            'applicationParties.*.email' => [
                'required',
            ],
            'applicationParties.*.currentAddress' => [
                'required',
            ],
            'broker.name' => [
                'required',
            ],
            'broker.brokerGroup.name' => [
                'required',
            ],
            'broker.brokerGroup.fullAddress' => [
                'required',
            ],
            'broker.brokerGroup.creditAuthDetails' => [
                'required',
            ],
            'broker.brokerGroup.abn' => [
                'required',
            ],
            'broker.brokerGroup.legalEntityName' => [
                'required',
            ],
            'preferencesAndPriorities.preferences.preferredLoanAmount' => [
                'required',
            ],
            'preferencesAndPriorities.preferences.preferredBalloon' => [
                'required_unless:loan.appLoanType,'.AppLoanType::personalLoan()->value,
            ],
            'preferencesAndPriorities.preferences.preferredTerm' => [
                'required',
            ],
            'preferencesAndPriorities.preferences.preferredSettlement' => [
                'required',
            ],
            'preferencesAndPriorities.preferences.preferredPayment' => [
                'required',
            ],
            'preferencesAndPriorities.preferences.preferredFrequency' => [
                'required',
            ],
            'preferencesAndPriorities.preferences.additionalPayments' => [
                'required',
            ],
            'preferencesAndPriorities.preferences.preferredLender' => [
                'required',
            ],
            'preferencesAndPriorities.preferences.lenderReason' => [
                'required',
            ],
            'preferencesAndPriorities.priorities.customerPriorities' => [
                'required',
            ],
            'preferencesAndPriorities.priorities.otherCustomerPriorities' => [
                'required',
            ],
            'primaryLender.lender.name' => [
                'required',
            ],
            'primaryLender.loanTerm' => [
                'required',
            ],
            'primaryLender.loanRate' => [
                'required',
            ],
            'primaryLender.requiredAmount' => [
                'required',
            ],
            'primaryLender.monthlyRepayment' => [
                'required',
                'numeric',
                'min:1',
            ],
            'loan.originationFee' => [
                'required',
            ],
            'loan.establishmentFee' => [
                'required',
            ],
            'loan.riskFee' => [
                'required',
            ],
            'loan.ppsrFee' => [
                'required',
            ],
            'secondaryLender.lender.name' => [
                'required',
            ],
            'secondaryLender.loanTerm' => [
                'required',
            ],
            'secondaryLender.baseRate' => [
                'required',
            ],
            'secondaryLender.monthlyRepayment' => [
                'required',
                'numeric',
                'min:1',
            ],
            'recommendationReasons.cost' => [
                'required',
            ],
            'recommendationReasons.customerStatedPriorities' => [
                'required',
            ],
            'recommendationReasons.customerStatedNeedsAndObjectives' => [
                'required',
            ],
            'recommendationReasons.customerPersonalCircumstances' => [
                'required',
            ],
            'recommendationReasons.meetsTargetMarketDetermination' => [
                'required',
            ],
            'recommendationReasons.whyCustomerDoesNotMeetTargetMarket' => [
                'required_if:meetsTargetMarketDetermination,false',
            ],
            'recommendationReasons.referralPartnerName' => [
                'required_if_accepted:payingReferralFees',
            ],
            'recommendationReasons.referralFeeMethod' => [
                'required_if_accepted:payingReferralFees',
            ],
            'recommendationReasons.referralFeeEstimate' => [
                'required_if_accepted:payingReferralFees',
            ],
            'recommendationReasons.secondaryLenderReason' => [
                'required',
            ],
            'liabilityPaymentFrequencies' => [
                function ($attribute, array $value, Closure $fail) {
                    if (in_array(null, $value)) {
                        $fail('One or more liabilities is missing a payment frequency.');
                    }
                },
            ],
        ];
    }

    public static function coPilotApplication(): array
    {
        return [
            'applicantType' => [
                'required',
            ],
            'primaryApplicant.first_name' => [
                'required_if:applicantType,people',
            ],
            'primaryApplicant.last_name' => [
                'required_if:applicantType,people',
            ],
            'primaryApplicant.mobile_phone' => [
                'required_if:applicantType,people',
                'required_if:primaryApplicant.email,null',
            ],
            'primaryApplicant.email' => [
                'required_if:applicantType,people',
                'required_if:primaryApplicant.mobile_phone,null',
            ],
            'primaryBusinessLegalName' => [
                'required_if:applicantType,businesses',
            ],
            'missingResidentialSituationOnOccupancy' => [
                'boolean',
                'declined',
            ],
            'missingIncomeOnBusinessOrApplicant' => [
                'boolean',
                'declined',
            ],
        ];
    }
}
