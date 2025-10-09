<?php

declare(strict_types=1);

namespace App\Insights\Publishers;

use App\Concerns\Xml\TriesFromXmlElement;
use App\Equifax\Enums\CommercialAccountTypeCode;
use App\Equifax\Enums\ConsumerAccountTypeCode;
use App\Insights\Concerns\DefaultApplyInsight;
use App\Insights\Contracts\InsightPublisher;
use App\Insights\Data\AccountInsight;
use App\Insights\Enums\DataSource;
use App\Insights\Enums\InsightType;
use App\Models\Application\EquifaxReport;
use App\Models\Model;
use App\Nodifi\Enum\Kinds\Liability;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
use RuntimeException;
use Saloon\XmlWrangler\Data\Element;
use Saloon\XmlWrangler\XmlReader;

/** @implements \App\Insights\Contracts\InsightPublisher<EquifaxReport, AccountInsight> */
final class EquifaxAccountInsightsPublisher implements InsightPublisher
{
    use DefaultApplyInsight;
    use TriesFromXmlElement;

    public function extract(Model $model): Collection
    {
        if (is_null($model->response)) {
            throw new RuntimeException('Unable to process account insights without an Equifax response');
        }

        $consumerAccounts = XmlReader::fromString($model->response)
            ->removeNamespaces()
            ->element('response.product-data.enquiry-report.consumer-credit-file.accounts.account')
            ->collect()
            ->map(fn ($element) => $this->elementToAccountInsight($element));

        $commercialAccounts = XmlReader::fromString($model->response)
            ->removeNamespaces()
            ->element('response.product-data.enquiry-report.commercial-credit-file.accounts.account')
            ->collect()
            ->map(fn ($element) => $this->elementToAccountInsight($element, true));

        return $consumerAccounts
            ->merge($commercialAccounts)
            ->filter()
            ->values();
    }

    public function supports(DataSource $dataSource, InsightType $insightType): bool
    {
        return $dataSource === DataSource::Equifax
            && $insightType === InsightType::Account;
    }

    private function elementToAccountInsight(Element $element, bool $isCommercial = false): ?AccountInsight
    {
        $content = $element->getContent();

        $equifaxFinancialInstitution = $this->equifaxFinancialInstitution($content);
        $financialInstitution = FinancialInstitution::tryFrom($equifaxFinancialInstitution) ?: FinancialInstitution::other();

        $latestMaximumAmountCredit = $this->elementOrNull($content, 'latest-maximum-amount-credit');
        $currencyCode = $this->elementOrNull($content, 'latest-maximum-amount-credit')?->getAttributes()['currency-code'] ?? null;

        if (filled($currencyCode) && $currencyCode !== 'AUD') {
            return null;
        }

        return new AccountInsight(
            liability: $this->liability($content, $isCommercial),
            financialInstitution: $financialInstitution,
            otherFinancialInstitution: $financialInstitution === FinancialInstitution::other() ? $equifaxFinancialInstitution : null,
            amount: filled($latestMaximumAmountCredit?->getContent()) ? Money::make((float) $latestMaximumAmountCredit->getContent()) : null,
        );
    }

    private function liability(array $content, bool $isCommercial = false): ?Liability
    {
        $accountType = $this->elementOrNull($content, 'account-type');

        if (is_null($accountType)) {
            return null;
        }

        $accountTypeCode = $accountType->getAttributes()['code'] ?? null;

        return $isCommercial
            ? $this->commercialLiability($accountTypeCode)
            : $this->consumerLiability($accountTypeCode);
    }

    private function consumerLiability(?string $accountTypeCode): ?Liability
    {
        return match (ConsumerAccountTypeCode::tryFromNull($accountTypeCode)) {
            ConsumerAccountTypeCode::AutoLoan => Liability::carLoan(),
            ConsumerAccountTypeCode::BuyNowPayLaterFacility,
            ConsumerAccountTypeCode::BuyNowPayLaterTransaction => Liability::otherLoan(),
            ConsumerAccountTypeCode::ContinuingCreditContract,
            ConsumerAccountTypeCode::ChargeCard => Liability::creditCard(),
            ConsumerAccountTypeCode::Overdraft => Liability::overdraft(),
            ConsumerAccountTypeCode::PersonalLoanFixedTerm,
            ConsumerAccountTypeCode::PersonalLoanRevolving => Liability::unsecuredPersonalLoan(),
            ConsumerAccountTypeCode::EquipmentHireOrRental => Liability::otherAssetLoan(),
            ConsumerAccountTypeCode::RealPropertyMortgage => Liability::loanRealEstate(),
            default => null,
        };
    }

    private function commercialLiability(?string $accountTypeCode): ?Liability
    {
        return match (CommercialAccountTypeCode::tryFromNull($accountTypeCode)) {
            CommercialAccountTypeCode::BridgingFinance,
            CommercialAccountTypeCode::TradeFinance,
            CommercialAccountTypeCode::PremiumFinance => Liability::otherLoan(),
            CommercialAccountTypeCode::PPersonalLoan => Liability::unsecuredPersonalLoan(),
            CommercialAccountTypeCode::CreditCard,
            CommercialAccountTypeCode::DeferredPaymentDebitCard => Liability::creditCard(),
            CommercialAccountTypeCode::HirePurchase,
            CommercialAccountTypeCode::Leasing => Liability::otherAssetLoan(),
            CommercialAccountTypeCode::BankOverdraft => Liability::overdraft(),
            CommercialAccountTypeCode::RealEstateMortgage => Liability::loanRealEstate(),
            default => null,
        };
    }

    private function equifaxFinancialInstitution(array $content): ?string
    {
        $latestCreditProvider = $this->elementOrNull($content, 'latest-credit-provider')?->getContent();

        return $latestCreditProvider && is_array($latestCreditProvider) ? $this->stringOrNull($latestCreditProvider, 'name') : null;
    }
}
