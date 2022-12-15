<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\Enum\Plenti;

use App\Models\Application\Income;
use Spatie\Enum\Enum;

/**
 * @method static self agribusiness()
 * @method static self assetWealthManagement()
 * @method static self bankingAndCapitalMarkets()
 * @method static self constructionTransportation()
 * @method static self defence()
 * @method static self education()
 * @method static self energyOilGas()
 * @method static self entertainmentMedia()
 * @method static self financialServices()
 * @method static self government()
 * @method static self healthcare()
 * @method static self infrastructure()
 * @method static self insurance()
 * @method static self mining()
 * @method static self powerUtilities()
 * @method static self realEstate()
 * @method static self retailConsumer()
 * @method static self superannuation()
 * @method static self technology()
 * @method static self other()
 *
 * @method static bool isAgribusiness(int|string $value = null)
 * @method static bool isAssetWealthManagement(int|string $value = null)
 * @method static bool isBankingAndCapitalMarkets(int|string $value = null)
 * @method static bool isConstructionTransportation(int|string $value = null)
 * @method static bool isDefence(int|string $value = null)
 * @method static bool isEducation(int|string $value = null)
 * @method static bool isEnergyOilGas(int|string $value = null)
 * @method static bool isEntertainmentMedia(int|string $value = null)
 * @method static bool isFinancialServices(int|string $value = null)
 * @method static bool isGovernment(int|string $value = null)
 * @method static bool isHealthcare(int|string $value = null)
 * @method static bool isInfrastructure(int|string $value = null)
 * @method static bool isInsurance(int|string $value = null)
 * @method static bool isMining(int|string $value = null)
 * @method static bool isPowerUtilities(int|string $value = null)
 * @method static bool isRealEstate(int|string $value = null)
 * @method static bool isRetailConsumer(int|string $value = null)
 * @method static bool isSuperannuation(int|string $value = null)
 * @method static bool isTechnology(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
class Industry extends Enum
{
    public static function fromIncome(?Income $income): Industry
    {
        return static::tryFrom(data_get($income, 'lender_plenti_industry')) ?: static::other();
    }

    protected static function values(): array
    {
        return [
            'agribusiness' => 'Agribusiness',
            'assetWealthManagement' => 'AssetWealthManagement',
            'bankingAndCapitalMarkets' => 'BankingAndCapitalMarkets',
            'constructionTransportation' => 'ConstructionTransportation',
            'defence' => 'Defence',
            'education' => 'Education',
            'energyOilGas' => 'EnergyOilGas',
            'entertainmentMedia' => 'EntertainmentMedia',
            'financialServices' => 'FinancialServices',
            'government' => 'Government',
            'healthcare' => 'Healthcare',
            'infrastructure' => 'Infrastructure',
            'insurance' => 'Insurance',
            'mining' => 'Mining',
            'powerUtilities' => 'PowerUtilities',
            'realEstate' => 'RealEstate',
            'retailConsumer' => 'RetailConsumer',
            'superannuation' => 'Superannuation',
            'technology' => 'Technology',
            'other' => 'Other',
        ];
    }
}
