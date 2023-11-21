<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\DataTransferObjects\ACL;
use App\Documents\DataTransferObjects\Applicant;
use App\Documents\DataTransferObjects\CPDD;
use App\Documents\DataTransferObjects\CreditRepresentitive;
use App\Documents\DataTransferObjects\Lender;
use App\Documents\DataTransferObjects\Loan;
use App\Documents\DataTransferObjects\Referrer;
use App\Nodifi\Money\Money;
use Illuminate\Support\Facades\Date;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Settings;

class CreditProposalDisclosureDocument implements Document, CanGeneratePdf
{
    /**
     * @param  Applicant[]  $applicants
     */
    public function __construct(
        public CreditRepresentitive $broker,
        public ACL $acl,
        public Applicant $applicant,
        public ?Applicant $coApplicant,
        public Lender $lender,
        public Loan $loan,
        public Referrer $referrer,
        public CPDD $cpdd,
    ) {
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
        return [
            'customer.name' => $this->applicant->name,
            'customer.address' => $this->applicant->address,
            'acl.entityName' => $this->acl->entityName,
            'acl.address' => $this->acl->address,
            'acl.email' => $this->acl->email,
            'acl.number' => $this->acl->number,
            'acl.abn' => $this->acl->abn,
            'broker.name' => $this->broker->name,
            'broker.entityName' => $this->broker->entityName,
            'broker.address' => $this->broker->address,
            'broker.phone' => $this->broker->phone,
            'broker.number' => $this->broker->number,
            'broker.abn' => $this->broker->abn,
            'coapplicant.name' => $this->coApplicant?->name,
            'cpdd.looking_for' => $this->cpdd->lookingFor,
            'cpdd.priorities' => $this->cpdd->priorities,
            'cpdd.needs_objectives' => $this->cpdd->needsObjectives,
            'cpdd.other_priorities' => $this->cpdd->otherPriorities,
            'cpdd.recommendation_reasoning' => $this->cpdd->recommendationReasoning,
            'cpdd.why_this_lender' => $this->cpdd->whyThisLender,
            'cpdd.client_budgeted_monthly_repayment' => Money::make($this->loan->budgetedPaymentAmount)->toDollars(),
            'cpdd.lender_preference' => $this->cpdd->clientLenderPreference,
            'cpdd.client_additional_payments' => $this->cpdd->clientAdditionalPayments,
            'cpdd.client_settlement' => $this->cpdd->clientSettlement,
            'loan.requested_payment_frequency' => $this->loan->requestedPaymentFrequency,
            'loan.requested_term_months' => $this->loan->requestedTerm,
            'loan.requested_balloon' => Money::make($this->loan->requestedBalloon)->toDollars(),
            'loan.sale_type' => $this->loan->saleType,
            'loan.lender' => $this->lender->name,
            'loan.term' => $this->loan->term,
            'loan.amount_financed' => Money::make($this->loan->amountFinanced)->toDollars(),
            'loan.balloon_amount' => Money::make($this->loan->balloonAmount)->toDollars(),
            'loan.origination_fee' => Money::make($this->loan->originationFee)->toDollars(),
            'total_commission_payable' => Money::make($this->loan->totalComission)->toDollars(),
            'establishment_fee' => Money::make($this->loan->establishmentFee)->toDollars(),
            'risk_fee' => Money::make($this->loan->riskFee)->toDollars(),
            'ppsr_fee' => Money::make($this->loan->ppsrFee)->toDollars(),
            'total_fees' => Money::make($this->loan->totalFees())->toDollars(),
            'referral_partner_name' => $this->referrer->name,
            'referral_commission' => Money::make($this->referrer->comissionPlanFee)->toDollars(),
            'document_version_control' => 'LMGAF'.Date::now()->format('Ymd'),
        ];
    }

    public function convertToPDF(string $filename): void
    {
        Settings::setPdfRendererPath(base_path('vendor/dompdf/dompdf'));
        Settings::setPdfRendererName(Settings::PDF_RENDERER_DOMPDF);
        $content = IOFactory::load(storage_path("app/{$filename}.docx"));
        $content->save(storage_path("app/{$filename}.pdf"), 'PDF');
    }
}
