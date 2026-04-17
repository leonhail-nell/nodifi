<?php

declare(strict_types=1);

namespace App\Enums\Applications;

use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\LoanProduct;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Lixi\Enum as Lixi;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ProductType: string
{
    case ChattelMortgageSSA = 'chattel-mortgage-ssa';

    case ConsumerLoan = 'consumer-loan';

    case PersonalLoan = 'personal-loan';

    case LeaseNovatedLease = 'lease-novated-lease';

    case RentalOperatingLease = 'rental-operating-lease';

    case InsurancePremiumFunding = 'insurance-premium-funding';

    case BusinessFunding = 'business-funding';

    case InvestmentCommercialProperty = 'investment-commercial-property';

    public static function defaultForApplication(Application $application): ?self
    {
        return match ($application->application_form_type) {
            ApplicationFormType::Business => self::ChattelMortgageSSA,
            ApplicationFormType::Individual => $application->isCommercial()
                ? self::ChattelMortgageSSA
                : self::ConsumerLoan,
            default => null,
        };
    }

    public static function tryDefaultForApplication(?Application $application): ?self
    {
        return filled($application) ? self::defaultForApplication($application) : null;
    }

    public static function tryFromLoanOrDefault(?Loan $loan): ?self
    {
        return self::tryDefaultForApplication($loan?->application);
    }

    public static function fromLixiLoanType(?Lixi\LoanType $loanType, bool $isForBusinessPurposes): self
    {
        if (is_null($loanType)) {
            return self::ConsumerLoan;
        }

        if ($isForBusinessPurposes && ! is_null($productType = match ($loanType) {
            Lixi\LoanType::commercialHirePurchase(),
            Lixi\LoanType::financeLease(),
            Lixi\LoanType::lease(),
            Lixi\LoanType::lineOfCredit(),
            Lixi\LoanType::marginLoan(),
            Lixi\LoanType::overdraft(),
            Lixi\LoanType::termLoan() => self::BusinessFunding,
            default => null,
        })) {
            return $productType;
        }

        return match ($loanType) {
            Lixi\LoanType::amortisingHomeLoan() => self::ConsumerLoan,
            Lixi\LoanType::bankGuarantee(),
            Lixi\LoanType::bridgingFinance(),
            Lixi\LoanType::commercialBill(),
            Lixi\LoanType::invoiceFinancingLoan(),
            Lixi\LoanType::tradeFinanceLoan() => self::BusinessFunding,
            Lixi\LoanType::chattelMortgage(),
            Lixi\LoanType::commercialHirePurchase() => self::ChattelMortgageSSA,
            Lixi\LoanType::novatedLease() => self::LeaseNovatedLease,
            Lixi\LoanType::personalLoan() => self::PersonalLoan,
            Lixi\LoanType::financeLease(),
            Lixi\LoanType::lease(),
            Lixi\LoanType::operatingLease() => self::RentalOperatingLease,
            default => self::ConsumerLoan,
        };
    }

    /**
     * @return ProductType[]
     */
    public static function validFor(?ApplicationFormType $applicationFormType, bool $isForBusinessUse): array
    {
        return match ([$applicationFormType, $isForBusinessUse]) {
            [ApplicationFormType::Business, true],
            [ApplicationFormType::Individual, true] => [
                self::ChattelMortgageSSA,
                self::RentalOperatingLease,
                self::BusinessFunding,
                self::InsurancePremiumFunding,
                self::LeaseNovatedLease,
                self::InvestmentCommercialProperty,
            ],
            [ApplicationFormType::Individual, false] => [
                self::ConsumerLoan,
                self::PersonalLoan,
            ],
            default => [],
        };
    }

    /**
     * @return ProductType[]
     */
    public static function validForApplication(Application $application): array
    {
        return self::validFor(
            $application->application_form_type,
            $application->isCommercial()
        );
    }

    public static function fromLoanProduct(?LoanProduct $loanProduct): ?self
    {
        return match ($loanProduct) {
            LoanProduct::consumerAsset() => self::ConsumerLoan,
            LoanProduct::commercialAsset() => self::ChattelMortgageSSA,
            LoanProduct::consumerUnsecured() => self::PersonalLoan,
            default => null,
        };
    }

    public function supportsStructuredPayments(): bool
    {
        return in_array($this, [
            self::ChattelMortgageSSA,
            self::ConsumerLoan,
            self::PersonalLoan,
            self::LeaseNovatedLease,
            self::RentalOperatingLease,
            self::InsurancePremiumFunding,
            self::InvestmentCommercialProperty,
        ]);
    }

    public function toLabel(): string
    {
        return match ($this) {
            self::ChattelMortgageSSA => 'Chattel Mortgage / SSA',
            self::ConsumerLoan => 'Consumer Asset Finance',
            self::PersonalLoan => 'Consumer Personal Loan',
            self::LeaseNovatedLease => 'Lease / Novated Lease',
            self::RentalOperatingLease => 'Rental / Operating Lease',
            self::InsurancePremiumFunding => 'Insurance Premium Funding',
            self::BusinessFunding => 'Business Funding',
            self::InvestmentCommercialProperty => 'Investment - Commercial Property',
        };
    }

    public function toLoanType(): LoanType
    {
        return match ($this) {
            self::ChattelMortgageSSA,
            self::ConsumerLoan,
            self::LeaseNovatedLease,
            self::RentalOperatingLease,
            self::InvestmentCommercialProperty => LoanType::assetFinance(),
            self::PersonalLoan,
            self::BusinessFunding,
            self::InsurancePremiumFunding => LoanType::unsecured(),
        };
    }

    public function isForBusinessPurposes(): bool
    {
        return match ($this) {
            self::ChattelMortgageSSA,
            self::RentalOperatingLease,
            self::BusinessFunding,
            self::InsurancePremiumFunding,
            self::LeaseNovatedLease,
            self::InvestmentCommercialProperty => true,
            self::ConsumerLoan,
            self::PersonalLoan => false,
        };
    }

    /**
     * @return Frequency[]
     */
    public function supportedPaymentFrequencies(): array
    {
        return match ($this) {
            self::InvestmentCommercialProperty => [
                Frequency::monthly(),
                Frequency::quarterly(),
                Frequency::halfYearly(),
                Frequency::annual(),
            ],
            self::ChattelMortgageSSA,
            self::LeaseNovatedLease,
            self::RentalOperatingLease => [
                Frequency::monthly(),
                Frequency::quarterly(),
                Frequency::halfYearly(),
                Frequency::annual(),
                Frequency::structured(),
            ],
            self::InsurancePremiumFunding => [
                Frequency::weekly(),
                Frequency::fortnightly(),
                Frequency::monthly(),
                Frequency::quarterly(),
                Frequency::halfYearly(),
                Frequency::annual(),
                Frequency::structured(),
            ],
            default => [
                Frequency::weekly(),
                Frequency::fortnightly(),
                Frequency::monthly(),
            ],
        };
    }

    public function isSecured(): bool
    {
        return $this->toLoanType() === LoanType::assetFinance();
    }

    public function supportsPolicyPurchases(): bool
    {
        return match ($this) {
            self::ChattelMortgageSSA,
            self::ConsumerLoan,
            self::LeaseNovatedLease,
            self::RentalOperatingLease,
            self::InvestmentCommercialProperty => true,
            default => false,
        };
    }

    public function supportsBalloon(): bool
    {
        return ! in_array($this, [
            self::PersonalLoan,
            self::BusinessFunding,
            self::InsurancePremiumFunding,
            self::InvestmentCommercialProperty,
        ]);
    }

    public function supportsRepaymentType(): bool
    {
        return $this === self::InvestmentCommercialProperty;
    }

    public function supportsOriginationFee(): bool
    {
        return $this !== self::InvestmentCommercialProperty;
    }

    public function supportsPpsrFee(): bool
    {
        return $this !== self::InvestmentCommercialProperty;
    }

    public function supportsRiskFee(): bool
    {
        return $this !== self::InvestmentCommercialProperty;
    }
}
