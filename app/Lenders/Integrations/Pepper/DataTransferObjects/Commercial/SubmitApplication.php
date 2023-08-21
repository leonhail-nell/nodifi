<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\DataTransferObjects\PaymentDetails;
use App\Lenders\Integrations\Pepper\DataTransferObjects\TermsAndConditions;
use App\Lenders\Integrations\Pepper\Enum\ApplicationType;
use App\Lenders\Integrations\Pepper\Enum\RiskTier;
use App\Lenders\Integrations\Pepper\Enum\SupplierType;
use App\Models\Application\Application;
use App\Models\Application\Asset as AssetModel;
use App\Models\Application\Business;
use App\Models\Application\Part;
use App\Models\Application\Purchase;

class SubmitApplication extends DataTransferObject
{
    public string $brokersReference;

    /**
     * If passed an existing application number from a previously submitted
     * draft application, this request will be considered a resubmission.
     */
    public ?string $applicationNo;

    public ?string $loanWriter;

    public ?int $merchant;

    public ?SupplierType $supplierType;

    public ?ApplicationType $applicationType;

    public ?RiskTier $riskTier;

    public PrimaryApplicant $primaryApplicant;

    public FinancialDetails $financialDetails;

    public ?PaymentDetails $paymentDetails;

    /** @var \App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\Asset[]|null */
    public ?array $assets;

    /** @var \App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicant[]|null */
    public ?array $additionalApplicants;

    public bool $brokerDeclaration;

    public bool $privacyFlag;

    private static TermsAndConditions $terms;

    public string $messageToCreditAnalyst;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'supplierType' => SupplierType::tryFrom($parameters['supplierType'] ?? null),
            'applicationType' => ApplicationType::tryFrom($parameters['applicationType'] ?? null),
            'riskTier' => RiskTier::tryFrom($parameters['riskTier'] ?? null),
        ]));
    }

    public static function fromApplication(Application $application): static
    {
        static::prepareForSubmission($application);

        return new static([
            'brokersReference' => $application->guid,
            'applicationNo' => static::getApplicationNo($application),
            'supplierType' => SupplierType::fromNodifi($application->loan->sale_type),
            'applicationType' => $application->loan->lender->pepper->applicationType,
            'riskTier' => RiskTier::tryFrom($application->loan->lender_pepper_risk_tier),
            'primaryApplicant' => PrimaryApplicant::fromApplication($application),
            'additionalApplicants' => static::getEntities($application),
            'assets' => [Asset::fromPurchase($application->purchases->first())],
            'financialDetails' => FinancialDetails::fromLoan($application->loan),
            'paymentDetails' => PaymentDetails::fromLoan($application->loan),
            'brokerDeclaration' => static::$terms->brokerDeclaration,
            'privacyFlag' => static::$terms->privacyFlag,
            'messageToCreditAnalyst' => $application->loan->submission_comments,
        ]);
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
            'merchant',
            'brokerDeclaration',
            'financialDetails',
            'paymentDetails',
            'privacyFlag',
        ]);
    }

    private static function prepareForSubmission(Application $application)
    {
        $application->load([
            'assets',
            'businesses.addresses',
            'lenderSubmissions' => fn ($query) => $query->active(),
            'loan',
            'owner.ownedConnectors',
            'purchases',
        ]);

        $application->loan->setRelation('application', $application);

        $application->assets->each(fn (AssetModel $asset) => $asset->setRelation('application', $application));
        $application->businesses->each(fn (Business $business) => $business->setRelation('application', $application));
        $application->purchases->each(fn (Purchase $purchase) => $purchase->setRelation('application', $application));

        static::$terms = TermsAndConditions::fromApplication($application);
    }

    private static function getApplicationNo(Application $application): ?string
    {
        return $application->lenderSubmissions->last()?->external_reference;
    }

    private static function getEntities(Application $application): ?array
    {
        return $application->isCommercialIndividual()
            ? [AdditionalApplicant::fromPerson($application->primaryApplicant())]
            : $application
                ->parts
                ->reject->isIndividualApplicant()
                ->map(fn (Part $part) => AdditionalApplicant::fromPart($part))
                ->values()
                ->toArray();
    }
}
