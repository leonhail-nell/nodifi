<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Enums\PdfGenerator;
use App\Enums\Applications\ProductType;
use App\Enums\Documents\BrokerageAndOriginationInvoiceTarget;
use App\Enums\Documents\BrokerageAndOriginationInvoiceType;
use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Lender;
use App\Models\Application\Person;
use App\Nodifi\Enum\ApplicantType;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\MakeFile\pdf\Concerns\GeneratesPdfUrl;
use App\Nodifi\Money\Money;
use Brick\Math\RoundingMode;
use DateTimeInterface;

class BrokerageAndOriginationFeeInvoice implements CanGeneratePdf, Document
{
    use GeneratesPdfUrl;

    private Person|Business|null $primaryApplicant;

    private Lender $lender;

    public function __construct(
        private Application $application,
        private BrokerageAndOriginationInvoiceType $invoiceType,
        private LenderSlug $lenderSlug,
        private BrokerageAndOriginationInvoiceTarget $invoiceTo,
        private DateTimeInterface $invoiceDate,
        private string $invoiceReference,
        private string $lineItemDescription,
        private Money $priceIncGst,
        private string $accountName,
        private string $accountBsb,
        private string $accountNumber,
        private bool $isDraft = false,
    ) {
        $this->primaryApplicant = $application->primaryApplicantType() === ApplicantType::business()->value
            ? $application->primaryBusiness()
            : $application->primaryApplicant();

        $this->lender = $lenderSlug->toApplicationLender();
    }

    public function pdfTemplate(): string
    {
        return 'pdf.brokerage-and-origination-fee-invoice';
    }

    public function name(): string
    {
        return "{$this->invoiceType->value} Fee Invoice for Application {$this->application->applicationName()}";
    }

    public function data(): array
    {
        return [
            'isDraft' => $this->isDraft,
            'logoPath' => $this->application->group->settings->theme->logoPath ? self::fileUrl($this->application->group->settings->theme->logoPath) : resource_path('/img/logos/lmgaf.png'),
            'invoiceToName' => $this->invoiceToName(),
            'invoiceToAddress' => $this->invoiceToAddress(),
            'invoiceToAbn' => $this->invoiceToAbn(),
            'invoiceDate' => $this->invoiceDate->format('d/m/Y'),
            'referenceNumber' => $this->invoiceReference,
            'lineItemDescription' => $this->lineItemDescription,
            'totalExGst' => $this->totalExGst(),
            'totalGst' => $this->totalGst(),
            'total' => $this->priceIncGst->toDollars(),
            'accountName' => $this->application->group?->account_name ?? $this->accountName,
            'accountBsb' => $this->application->group?->bsb_number ?? $this->accountBsb,
            'accountNumber' => $this->application->group?->account_number ?? $this->accountNumber,
            'businessName' => $this->application->group?->name,
            'businessAbn' => vsprintf('ABN: %s', [
                $this->application->group?->abn,
            ]),
            'businessAddress1' => $this->application->group?->address,
            'businessAddress2' => $this->application->group?->formatAddressLocality(),
            'clientName' => $this->clientName(),
            'clientAddress' => $this->primaryApplicant?->current_address?->fullAddress(),
            'financeType' => $this->application->loan?->product_type?->toLabel() ?: ProductType::defaultForApplication($this->application)?->toLabel() ?: '-',
            'loanTerm' => vsprintf('%s %s', [
                $this->application->loan?->actual_term_payments ?: '-',
                Frequency::from($this->application->loan?->actual_payment_frequency ?: Frequency::monthly()->value)->suffix(),
            ]),
            'lenderReference' => $this->application->loan?->actual_lender_reference,
            'wholeSaleRate' => $this->application->loan?->actual_base_rate,
            'amountFinanced' => $this->application->loan?->actual_total_amount_financed,
        ];
    }

    public function pdfGenerator(): PdfGenerator
    {
        return PdfGenerator::Gotenberg;
    }

    private function invoiceToName(): string
    {
        if ($this->invoiceTo === BrokerageAndOriginationInvoiceTarget::Lender) {
            return $this->lender->business_name;
        }

        if ($this->primaryApplicant instanceof Person) {
            return $this->primaryApplicant->fullname() ?: '';
        }

        if ($this->primaryApplicant instanceof Business) {
            return $this->primaryApplicant->registered_business_name ?: '';
        }

        return '[No Applicant]';
    }

    private function invoiceToAbn(): string
    {
        if (
            filled($this->primaryApplicant)
            && $this->invoiceTo === BrokerageAndOriginationInvoiceTarget::Customer
            && $this->primaryApplicant instanceof Business
        ) {
            return $this->primaryApplicant->abn_number ?: '';
        }

        return '';
    }

    private function invoiceToAddress(): string
    {
        if ($this->invoiceTo === BrokerageAndOriginationInvoiceTarget::Lender) {
            return $this->lender->address->fullAddress();
        }

        if (filled($this->primaryApplicant) && filled($this->primaryApplicant->current_address)) {
            return $this->primaryApplicant->current_address?->fullAddress();
        }

        return '[No Applicant Address]';
    }

    private function clientName(): string
    {
        if ($this->primaryApplicant instanceof Business) {
            return $this->primaryApplicant->business_legal_name ?: $this->primaryApplicant->registered_business_name ?: '';
        }

        if ($this->primaryApplicant instanceof Person && $this->application->type === ApplicationType::consumerJoint()) {
            return $this->application->name ?: '';
        }

        return $this->primaryApplicant?->fullname() ?: '';
    }

    private function totalExGst(): string
    {
        return Money::make(
            $this->priceIncGst
                ->getAmount()
                ->toBigDecimal()
                ->dividedBy(11, 3, RoundingMode::HALF_UP)->multipliedBy(10)->toFloat()
        )->toDollars();
    }

    private function totalGst(): string
    {
        return Money::make(
            $this->priceIncGst
                ->getAmount()
                ->toBigDecimal()
                ->dividedBy(11, 4, RoundingMode::HALF_UP)->toFloat()
        )->toDollars();
    }
}
