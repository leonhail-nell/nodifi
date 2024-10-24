<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\MyCRM\Data\CreditLicense;
use App\Nodifi\Money\Money;
use App\User;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;

class MyCRMCreditProposalDisclosureDocument extends CreditProposalDisclosureDocument
{
    public function __construct(
        Person $applicant,
        private Application $application,
        private CreditLicense $creditLicense,
    ) {
        parent::__construct($applicant);

        $this->ensureRequiredInput();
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
        $establishmentFee = Money::make($this->application->loan?->actual_bank_fees ?: 0);
        $riskFee = Money::make($this->application->loan?->actual_risk_fee ?: 0);
        $ppsrFee = Money::make($this->application->loan?->actual_ppsr_fee ?: 0);

        /** @var Group $partner */
        $partner = $this->application->group;

        /** @var User $creditRep */
        $creditRep = $this->application->loan_writer;

        return [
            'currentDate' => Date::now()->format('Y-m-d'),

            'licenseeName' => $this->creditLicense->name,
            'licenseeAbn' => $this->creditLicense->businessNumber,
            'licenseeAcl' => $this->creditLicense->creditLicenseNumber,
            'licenseePhone' => $this->creditLicense->phone,
            'licenseeAddress' => $this->creditLicense->address,

            'partnerName' => $partner->name,
            'partnerCrn' => $this->creditLicense->orgCreditRepresentativeNumber ?: 'N/A',
            'partnerAddressLine1' => $partner->address ? strtoupper($partner->address) : 'N/A',
            'partnerAddressLine2' => $partner->formatAddressLocality(),
            'partnerAbn' => $partner->abn ?: 'N/A',
            'partnerPhone' => $partner->phone ?: 'N/A',

            'creditRepName' => $creditRep->name ?: 'N/A',
            'creditRepCrn' => $this->creditLicense->creditRepresentativeNumber ?: 'N/A',
            'creditRepEmail' => $creditRep->email,
            'creditRepAbn' => $creditRep->contractor_abn ?: 'N/A',
            'creditRepPhone' => $creditRep->phone ?: 'N/A',

            'applicants' => $applicants->map(fn ($applicant) => [
                'name' => $applicant->name(),
                'email' => $applicant->email,
            ])->all(),

            'financier' => $this->application->loan?->actualLender?->name ?? Str::title($this->application->creditProposalDisclosure?->lender_name),
            'financedAmount' => $amountFinanced->toDollars(),
            'financeTerm' => $this->application->loan?->actual_term_months,
            'balloon' => Money::make($this->application->loan?->actual_balloon ?: 0)->toDollars(),
            'monthlyRepayment' => Money::make($this->application->loan?->actual_monthly_payments ?: 0)->toDollars(),
            'originationFee' => Money::make($this->application->loan?->actual_broker_fee ?: 0)->toDollars(),
            'establishmentFee' => $establishmentFee->toDollars(),
            'riskFee' => $riskFee->toDollars(),
            'ppsrFee' => $ppsrFee->toDollars(),
            'totalBankFees' => $establishmentFee->add($riskFee, $ppsrFee)->toDollars(),
            'creditAvailable' => $amountFinanced->minus($establishmentFee->add($riskFee)->add($ppsrFee))->toDollars(),

            'referralPartner' => $this->application->creditProposalDisclosure?->referral_partner_name ?: 'N/A',
            'feeEstimate' => $this->application->creditProposalDisclosure->referral_partner_name
                ? Money::make($this->application->creditProposalDisclosure->referral_fee_estimate)->toDollars()
                : '$0.00',
        ];
    }

    private function ensureRequiredInput(): void
    {
        throw_unless(
            $this->application->loan,
            DocumentGenerationFailed::missingData(static::class, 'Application is missing loan')
        );

        throw_unless(
            ($this->application->loan->actualLender || $this->application->creditProposalDisclosure?->lender_name),
            DocumentGenerationFailed::missingData(static::class, 'Application is missing actual lender')
        );

        throw_unless(
            $this->application->creditProposalDisclosure,
            DocumentGenerationFailed::missingData(static::class, 'Application is missing cpd data')
        );

        throw_unless(
            $this->application->group,
            DocumentGenerationFailed::missingData(static::class, 'Application is missing group')
        );

        throw_unless(
            $this->application->loan_writer,
            DocumentGenerationFailed::missingData(static::class, 'Application is missing owner')
        );
    }
}
