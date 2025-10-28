<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer;

use App\Enums\LenderSlug;
use App\Enums\TermSlug;
use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\DataTransferObjects\PaymentDetails;
use App\Lenders\Integrations\Pepper\Enum\RiskTier;
use App\Lenders\Integrations\Pepper\Enum\SupplierType;
use App\Models\Application\Application;
use App\Models\Application\Purchase;
use Illuminate\Support\Str;
use InvalidArgumentException;

final class SubmitApplication extends DataTransferObject
{
    public ?AdditionalIndividualApplicant $additionalIndividualApplicant;

    public ?string $applicationNo;

    /** @var \App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Asset[] */
    public array $assets;

    public bool $brokerDeclaration;

    public ?string $brokersReference;

    public FinancialDetails $financialDetails;

    /** @var \App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Insurance[]|null */
    public ?array $insurances;

    /**
     * Loan writer may be instantiated as `null` and set later using `withLoanWriter`
     */
    public ?string $loanWriter;

    /**
     * Merchant may be instantiated as `null` and set later using `withMerchant`
     */
    public ?int $merchant;

    public string $messageToCreditAnalyst;

    public ?PaymentDetails $paymentDetails;

    public PrimaryIndividualApplicant $primaryIndividualApplicant;

    public ?RiskTier $riskTier;

    public Serviceability $serviceability;

    public bool $submissionRequired;

    public ?array $supplierIds;

    public SupplierType $supplierType;

    /** @var \App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\UnaccreditedSupplierDetail[] | null */
    public ?array $unaccreditedSupplierDetails;

    /** @var \App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\PaymentDetails[] | null */
    public ?array $vendorPaymentDetails;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'supplierType' => SupplierType::from($parameters['supplierType'] ?? ''),
            'riskTier' => RiskTier::tryFrom($parameters['riskTier'] ?? ''),
        ]));
    }

    public static function fromModel(Application $application): self
    {
        return new self([
            'additionalIndividualApplicant' => ($secondary = $application->people->first->isNonPrimaryApplicant())
                ? AdditionalIndividualApplicant::fromModel($secondary)
                : null,
            'submissionRequired' => $application->loan?->lender->pepper->submissionRequired ?: false,
            'applicationNo' => $application->loan?->lender->pepper->submissionRequired
                ? $application
                    ->lenderSubmissions
                    ->filter->isSuccessful()
                    ->filter->isForLender(LenderSlug::Pepper)
                    ->sortByDesc->created_at
                    ->first()
                    ?->external_reference
                : null,
            'assets' => self::getAssets($application),
            'brokerDeclaration' => $application
                ->commitments
                ->contains->hasTerm(TermSlug::PepperBrokerDeclaration001),
            'brokersReference' => Str::limit(vsprintf('API-%s (%s)', [
                $application->display_name,
                $application->guid,
            ]), 252),
            'financialDetails' => FinancialDetails::fromModel($application->loan),
            'messageToCreditAnalyst' => Str::of($application->loan?->submission_comments ?: '')
                ->stripHtml()
                ->stripUnicode()
                ->toString(),
            'paymentDetails' => PaymentDetails::fromLoan($application->loan),
            'primaryIndividualApplicant' => PrimaryIndividualApplicant::fromModel(
                $application->people->first->isPrimaryApplicant(),
            ),
            'riskTier' => RiskTier::tryFrom($application->loan?->lender_pepper_risk_tier ?: ''),
            'serviceability' => Serviceability::fromModel($application),
            'supplierType' => SupplierType::fromNodifi($application->loan?->sale_type)
                ?: throw new InvalidArgumentException('The `supplierType` must not be null.'),
        ]);
    }

    /**
     * @return \App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Asset[]
     */
    private static function getAssets(Application $application): array
    {
        return $application
            ->purchases
            ->map(fn (Purchase $purchase) => Asset::fromModel($purchase))
            ->values()
            ->toArray();
    }

    public function withLoanWriter(string $loanWriter): static
    {
        $this->loanWriter = $loanWriter;

        return $this;
    }

    public function withMerchant(int $merchant): static
    {
        $this->merchant = $merchant;

        return $this;
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'submissionRequired',
            'additionalIndividualApplicant',
            'assets',
            'brokerDeclaration',
            'financialDetails',
            'merchant',
            'paymentDetails',
            'primaryIndividualApplicant',
            'serviceability',
        ]);
    }
}
