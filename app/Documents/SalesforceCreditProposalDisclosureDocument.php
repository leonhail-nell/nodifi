<?php

declare(strict_types=1);

namespace App\Documents;

use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;

class SalesforceCreditProposalDisclosureDocument extends CreditProposalDisclosureDocument
{
    public function __construct(
        Person $applicant,
        private Application $application,
        private Relationship $relationship,
        private Partner $partner,
    ) {
        parent::__construct($applicant);
    }

    public function data(): array
    {
        $applicants = $this
            ->application
            ->people
            ->filter->isApplicant()
            ->take(2)
            ->values();

        $amountFinanced = Money::make($this->application->loan?->actual_total_amount_financed ?: 0);
        $requiredLoanAmount = Money::make($this->application->loan?->actual_required_loan_amount ?: 0);
        $establishmentFee = Money::make($this->application->loan?->actual_bank_fees ?: 0);
        $riskFee = Money::make($this->application->loan?->actual_risk_fee ?: 0);
        $ppsrFee = Money::make($this->application->loan?->actual_ppsr_fee ?: 0);
        $otherBankFees = Money::make($this->application->loan?->actual_other_bank_fees ?: 0);
        $totalBankFees = Money::make($this->application->loan?->total_bank_fees ?: 0);
        $originationFee = Money::make($this->application->loan?->actual_broker_fee ?: 0);
        $originationFeeFinanced = (bool) $this->application->loan?->origination_fee_financed;
        $creditAvailable = $originationFeeFinanced
            ? $requiredLoanAmount->add($originationFee)
            : $requiredLoanAmount;

        return [
            'currentDate' => Date::now()->format('Y-m-d'),

            'licenseeName' => $this->partner->licenseeName(),
            'licenseeAbn' => $this->partner->licenseeAbn(),
            'licenseeAcl' => $this->partner->licenseeAcl(),
            'licenseePhone' => $this->partner->licenseePhone(),
            'licenseeAddress' => $this->partner->licenseeFullAddress(),

            'partnerName' => $this->partner->Legal_Entity_Name_Text__c,
            'partnerCrn' => $this->partner->Credit_Authority_Number__c,
            'partnerAddressLine1' => $this->partner->InvTo_Address_L1__c,
            'partnerAddressLine2' => $this->partner->InvTo_Address_L2__c,
            'partnerAbn' => $this->partner->Partner_ABN1__c,
            'partnerPhone' => $this->partner->Partner_Phone__c,

            'isCreditRep' => $this->relationship->isCreditRepresentitive(),
            'creditRepName' => $this->relationship->Contact_Name__c,
            'creditRepCrn' => $this->relationship->ACR_Number__c,
            'creditRepEmail' => $this->relationship->Contact_Email1__c,
            'creditRepAbn' => $this->relationship->Contractor_ABN__c,
            'creditRepPhone' => $this->relationship->Contact_Mobile1__c,

            'applicants' => $applicants->map(fn ($applicant) => [
                'name' => $applicant->name(),
                'email' => $applicant->email,
            ]),

            'financier' => $this->application->loan?->actualLender->name ?? Str::title($this->application->creditProposalDisclosure?->lender_name),
            'financedAmount' => $amountFinanced->toDollars(),
            'financeTerm' => vsprintf('%s %s', [
                $this->application->loan?->actual_term_payments ?: '-',
                Frequency::from($this->application->loan?->actual_payment_frequency ?: Frequency::monthly()->value)->suffix(),
            ]),
            'balloon' => Money::make($this->application->loan?->actual_balloon ?: 0)->toDollars(),
            'monthlyRepayment' => $this->application->loan?->actual_monthly_payments ?? 0,
            'originationFee' => $originationFee->toDollars(),
            'establishmentFee' => $establishmentFee->toDollars(),
            'riskFee' => $riskFee->toDollars(),
            'ppsrFee' => $ppsrFee->toDollars(),
            'otherBankFees' => $otherBankFees->toDollars(),
            'totalBankFees' => $totalBankFees->toDollars(),
            'creditAvailable' => $creditAvailable->toDollars(),

            'referralPayment' => $this->application->creditProposalDisclosure?->referral_payment,
            'referralPartner' => $this->application->creditProposalDisclosure?->referral_partner_name ?: 'N/A',
            'feeEstimate' => $this->application->creditProposalDisclosure?->formatted_referral_fee ?: Money::make(0)->toDollars(),
        ];
    }
}
