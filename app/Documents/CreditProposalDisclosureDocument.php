<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;
use App\Nodifi\Money\Money;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;

class CreditProposalDisclosureDocument implements CanGeneratePdf, Document
{
    use DefaultPdfGenerator;

    public function __construct(
        private Person $applicant,
        private Application $application,
        private Relationship $relationship,
        private Partner $partner,
    ) {
        $this->ensureRequiredInput();
    }

    public function name(): string
    {
        return sprintf(
            'CPDD for %s',
            $this->applicant->name ?: 'Application'
        );
    }

    public function pdfTemplate(): string
    {
        return 'pdf.credit-proposal-disclosure-document';
    }

    public function data(): array
    {
        $applicants = $this
            ->application
            ->people
            ->filter->isApplicant()
            ->take(2)
            ->values();

        $amountFinanced = Money::make($this->application->loan->quoted_naf);
        $establishmentFee = Money::make($this->application->loan->quoted_bank_fees);
        $riskFee = Money::make($this->application->loan->quoted_risk_fee);
        $ppsrFee = Money::make($this->application->loan->quoted_ppsr_fee);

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

            'creditRepName' => $this->relationship->Contact_Name__c,
            'creditRepCrn' => $this->relationship->ACR_Number__c,
            'creditRepEmail' => $this->relationship->Contact_Email1__c,
            'creditRepAbn' => $this->relationship->Contractor_ABN__c,
            'creditRepPhone' => $this->relationship->Contact_Mobile1__c,

            'applicants' => $applicants->map(fn ($applicant) => [
                'name' => $applicant->name(),
                'email' => $applicant->email,
            ]),

            'financier' => $this->application->loan->actualLender->name ?? Str::title($this->application->creditProposalDisclosure?->lender_name),
            'financedAmount' => $amountFinanced->toDollars(),
            'financeTerm' => $this->application->loan->quoted_term_months,
            'balloon' => Money::make($this->application->loan->quoted_balloon)->toDollars(),
            'monthlyRepayment' => Money::make($this->application->loan->quoted_monthly_payments)->toDollars(),
            'originationFee' => Money::make($this->application->loan->quoted_broker_fee)->toDollars(),
            'establishmentFee' => $establishmentFee->toDollars(),
            'riskFee' => $riskFee->toDollars(),
            'ppsrFee' => $ppsrFee->toDollars(),
            'totalBankFees' => $establishmentFee->add($riskFee, $ppsrFee)->toDollars(),
            'creditAvailable' => $amountFinanced->minus($establishmentFee->add($riskFee)->add($ppsrFee))->toDollars(),

            'referralPartner' => $this->application->creditProposalDisclosure?->referral_partner_name ?: 'N/A',
            'feeEstimate' => $this->application->creditProposalDisclosure?->referral_partner_name
                ? Money::make($this->application->creditProposalDisclosure?->referral_fee_estimate)->toDollars()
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
    }
}
