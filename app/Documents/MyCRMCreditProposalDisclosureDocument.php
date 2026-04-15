<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Concerns\RendersImages;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\MyCRM\Data\Brokers\BrokerLicenseData;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;

class MyCRMCreditProposalDisclosureDocument extends CreditProposalDisclosureDocument
{
    use RendersImages;

    public function __construct(
        Person $applicant,
        private Application $application,
        private BrokerLicenseData $creditLicense,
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

        $creditRep = $this->application->loan_writer;
        $partner = $this->application->loan_writer?->defaultGroup;

        throw_unless(
            $creditRep && $partner,
            DocumentGenerationFailed::missingData(static::class, 'missing a Loan Writer and/or default Group')
        );

        return [
            'currentDate' => Date::now()->format('Y-m-d'),
            'logoPath' => $this->groupDocumentLogoUrl($partner),

            'licenseeName' => $this->creditLicense->name,
            'licenseeAbn' => $this->creditLicense->businessNumber,
            'licenseeAcl' => $this->creditLicense->creditLicenseNumber,
            'licenseePhone' => $this->creditLicense->phone,
            'licenseeAddress' => $this->creditLicense->address,

            'partnerName' => $partner->legal_name,
            'partnerAddressLine1' => $partner->address ? strtoupper($partner->address) : null,
            'partnerAddressLine2' => $partner->formatAddressLocality(),
            'partnerAbn' => $partner->abn,
            'partnerPhone' => $partner->phone,

            'isCreditRep' => $this->creditLicense->isBrokerCreditRepresentative,
            'creditRepName' => $creditRep->name,
            'creditRepCrn' => $this->creditLicense->creditRepresentativeNumber,
            'creditRepEmail' => $creditRep->email,
            'creditRepAbn' => $creditRep->contractor_abn,
            'creditRepPhone' => $creditRep->phone,

            'applicants' => $applicants->map(fn ($applicant) => [
                'name' => $applicant->name(),
                'email' => $applicant->email,
            ])->all(),

            'financier' => filled($this->application->loan?->lender_name)
                ? $this->application->loan->lender_name
                : Str::title($this->application->creditProposalDisclosure?->lender_name ?: ''),
            'financedAmount' => $amountFinanced->toDollars(),
            'financeTerm' => $this->application->loan?->loan_term,
            'balloon' => Money::make($this->application->loan?->actual_balloon ?: 0)->toDollars(),
            'regularRepayment' => $this->regularRepayment(),
            'monthlyAccountKeepingFee' => Money::make($this->application->loan?->actual_account_fee)->toDollars(),
            'monthlyRepayment' => $this->application->loan->actual_monthly_payments ?? 0,
            'originationFee' => $originationFee->toDollars(),
            'establishmentFee' => $establishmentFee->toDollars(),
            'riskFee' => $riskFee->toDollars(),
            'ppsrFee' => $ppsrFee->toDollars(),
            'otherBankFees' => $otherBankFees->toDollars(),
            'totalBankFees' => $totalBankFees->toDollars(),
            'creditAvailable' => $creditAvailable->toDollars(),

            'referralPayment' => $this->application->creditProposalDisclosure?->referral_payment,
            'referralPartner' => $this->application->creditProposalDisclosure?->referral_partner_name,
            'feeEstimate' => $this->application->creditProposalDisclosure?->formatted_referral_fee ?: Money::make(0)->toDollars(),
        ];
    }

    protected function regularRepayment(): string
    {
        $frequency = Frequency::tryFrom($this->application->loan?->actual_payment_frequency) ?: Frequency::monthly();

        return sprintf('%s /%s',
            $this->application->loan?->regular_repayment?->toDollars() ?: Money::make(0)->toDollars(),
            $frequency->suffixSingular(),
        );
    }
}
