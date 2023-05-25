<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class FinancialAnalysisType extends DataTransferObject
{
    public string $UniqueID;

    public ?ReferencesType $aggregateReferences;

    public ?CarbonInterface $latestPeriodEndDate;

    public ?CarbonInterface $priorPeriodEndDate;

    public ?int $latestPeriodMonths;

    public ?int $priorPeriodMonths;

    public ?Money $latestTaxableIncome;

    public ?Money $priorTaxableIncome;

    public ?Money $latestSales;

    public ?float $salesGrowth;

    public ?Money $priorSales;

    public ?Money $latestRelatedPartyIncome;

    public ?Money $priorRelatedPartyIncome;

    public ?Money $latestTotalIncome;

    public ?Money $priorTotalIncome;

    public ?Money $latestGrossProfit;

    public ?float $latestGrossProfitRatio;

    public ?Money $priorGrossProfit;

    public ?float $priorGrossProfitRatio;

    public ?Money $latestDepreciationExpense;

    public ?Money $priorDepreciationExpense;

    public ?Money $latestAmortisationExpense;

    public ?Money $priorAmortisationExpense;

    public ?Money $latestInterestExpense;

    public ?Money $priorInterestExpense;

    public ?Money $latestNetProfitBeforeTax;

    public ?Money $priorNetProfitBeforeTax;

    public ?Money $latestEBIT;

    public ?Money $priorEBIT;

    public ?Money $latestEBITDA;

    public ?float $EBITDAGrowth;

    public ?Money $priorEBITDA;

    public ?Money $latestCash;

    public ?float $latestCashConversionDays;

    public ?Money $priorCash;

    public ?float $priorCashConversionDays;

    public ?Money $latestDebtors;

    public ?float $latestDebtorsDays;

    public ?Money $priorDebtors;

    public ?float $priorDebtorsDays;

    public ?Money $latestInventory;

    public ?float $latestInventoryDays;

    public ?Money $priorInventory;

    public ?float $priorInventoryDays;

    public ?Money $latestCurrentAssets;

    public ?float $latestCurrentAssetsRatio;

    public ?Money $priorCurrentAssets;

    public ?float $priorCurrentAssetsRatio;

    public ?Money $latestIntangibles;

    public ?Money $latestNetTangibleAssets;

    public ?Money $priorIntangibles;

    public ?Money $priorNetTangibleAssets;

    public ?Money $latestTotalAssets;

    public ?Money $latestNetAssets;

    public ?Money $priorTotalAssets;

    public ?Money $priorNetAssets;

    public ?Money $latestCreditors;

    public ?float $latestCreditorDays;

    public ?Money $priorCreditors;

    public ?float $priorCreditorDays;

    public ?Money $latestCurrentLiabilities;

    public ?Money $priorCurrentLiabilities;

    public ?Money $latestTotalLiabilities;

    public ?float $latestGR;

    public ?Money $priorTotalLiabilities;

    public ?float $priorGR;

    public ?float $latestICR;

    public ?float $priorICR;

    public ?Money $latestPaymentOnCommitments;

    public ?Money $latestCAFDS;

    public ?float $latestDSCR;

    public ?string $commentaryOnFinancials;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
