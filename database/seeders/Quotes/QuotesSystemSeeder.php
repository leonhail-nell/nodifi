<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use RuntimeException;

class QuotesSystemSeeder extends Seeder
{
    public function run()
    {
        throw_if(
            app()->environment('production'),
            new RuntimeException('Do not run `'.static::class.'` in production.'),
        );

        $this->call(AFSBaseRatesTableSeeder::class);
        $this->call(AMMFAllowableResidualsTableSeeder::class);
        $this->call(AMMFBaseRatesTableSeeder::class);
        $this->call(ANZEdgeAllowableResidualsTableSeeder::class);
        $this->call(ANZEdgeBaseRatesTableSeeder::class);
        $this->call(ANZOtherWheelsAllowableResidualsTableSeeder::class);
        $this->call(ANZOtherWheelsBaseRatesTableSeeder::class);
        $this->call(ANZOtherWheelsBrokerageLoadingTableSeeder::class);
        $this->call(AlexBankAutoBaseRatesSeeder::class);
        $this->call(AngleAllowableResidualTableSeeder::class);
        $this->call(AngleBaseRatesTableSeeder::class);
        $this->call(AutopayBaseRatesTableSeeder::class);
        $this->call(AutopayAllowableResidualsTableSeeder::class);
        $this->call(AzoraBaseRatesTableSeeder::class);
        $this->call(AzoraConsumerBaseRatesTableSeeder::class);
        $this->call(BrandedCommercialBaseRateTableSeeder::class);
        $this->call(BrandedConsumerBaseRateTableSeeder::class);
        $this->call(BrandedCommercialAllowableResidualsTableSeeder::class);
        $this->call(CapitalAllowableResidualsTableSeeder::class);
        $this->call(CapitalBaseRatesTableSeeder::class);
        $this->call(CapitalBrokerageLoadingTableSeeder::class);
        $this->call(FinanceOneCommercialBaseRatesTableSeeder::class);
        $this->call(FirstMacAllowableResidualsTableSeeder::class);
        $this->call(FirstMacBaseRatesTableSeeder::class);
        $this->call(FirstMacBrokerageLoadingTableSeeder::class);
        $this->call(FirstMacGreenCarsTableSeeder::class);
        $this->call(FlexiCommercialBaseRateTableSeeder::class);
        $this->call(DynamoneyBaseRateTableSeeder::class);
        $this->call(DynamoneyAllowableBalloonSeeder::class);
        $this->call(LatitudeBaseRateTableSeeder::class);
        $this->call(LatitudeAprTableSeeder::class);
        $this->call(LibertyCommercialBaseRateTableSeeder::class);
        $this->call(LibertyCommercialMaxNafFeeTableSeeder::class);
        $this->call(LibertyVariablesTableSeeder::class);
        $this->call(MetroAllowableResidualsTableSeeder::class);
        $this->call(MetroBaseRatesTableSeeder::class);
        $this->call(MetroBrokerageLoadingTableSeeder::class);
        $this->call(MetroConsumerRatesTableSeeder::class);
        $this->call(MoneyTechCommercialBaseRateTableSeeder::class);
        $this->call(MorrisBaseRatesTableSeeder::class);
        $this->call(NowFinanceBaseRatesTableSeeder::class);
        $this->call(PepperAllowableResidualsTableSeeder::class);
        $this->call(PepperBaseRatesTableSeeder::class);
        $this->call(PepperConsumerAllowableResidualsTableSeeder::class);
        $this->call(PepperConsumerBaseRatesTableSeeder::class);
        $this->call(PepperResidualGuidelinesCommercialAssetSeeder::class);
        $this->call(PlentiAutoMortgageAllowableResidualTableSeeder::class);
        $this->call(PlentiAutoMortgageBaseRatesTableSeeder::class);
        $this->call(PlentiBaseRateTableSeeder::class);
        $this->call(ResimacBaseRatesTableSeeder::class);
        $this->call(ResimacResidualGuidelinesTableSeeder::class);
        $this->call(SelfcoLeasingAgeChartTableSeeder::class);
        $this->call(SelfcoLeasingBaseRateTableSeeder::class);
        $this->call(WestpacBaseRatesTableSeeder::class);
        $this->call(WestpacResidualAmountTableSeeder::class);
        $this->call(WisrAutoRatesTableSeeder::class);
        $this->call(WisrPlBaseRatesTableSeeder::class);
        $this->call(QuoteLendersTableSeeder::class);
    }
}
