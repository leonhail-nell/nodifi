<?php

declare(strict_types=1);

namespace App\Enums\CommercialLending;

use App\Enums\Concerns\TriesFromNull;
use RuntimeException;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
enum AnzsicCode: string
{
    use TriesFromNull;

    case Code0111 = '0111';

    case Code0112 = '0112';

    case Code0113 = '0113';

    case Code0114 = '0114';

    case Code0115 = '0115';

    case Code0121 = '0121';

    case Code0122 = '0122';

    case Code0123 = '0123';

    case Code0131 = '0131';

    case Code0132 = '0132';

    case Code0133 = '0133';

    case Code0134 = '0134';

    case Code0135 = '0135';

    case Code0136 = '0136';

    case Code0137 = '0137';

    case Code0139 = '0139';

    case Code0141 = '0141';

    case Code0142 = '0142';

    case Code0143 = '0143';

    case Code0144 = '0144';

    case Code0145 = '0145';

    case Code0146 = '0146';

    case Code0149 = '0149';

    case Code0151 = '0151';

    case Code0152 = '0152';

    case Code0159 = '0159';

    case Code0160 = '0160';

    case Code0171 = '0171';

    case Code0172 = '0172';

    case Code0180 = '0180';

    case Code0191 = '0191';

    case Code0192 = '0192';

    case Code0193 = '0193';

    case Code0199 = '0199';

    case Code0201 = '0201';

    case Code0202 = '0202';

    case Code0203 = '0203';

    case Code0301 = '0301';

    case Code0302 = '0302';

    case Code0411 = '0411';

    case Code0412 = '0412';

    case Code0413 = '0413';

    case Code0414 = '0414';

    case Code0419 = '0419';

    case Code0420 = '0420';

    case Code0510 = '0510';

    case Code0521 = '0521';

    case Code0522 = '0522';

    case Code0529 = '0529';

    case Code0600 = '0600';

    case Code0700 = '0700';

    case Code0801 = '0801';

    case Code0802 = '0802';

    case Code0803 = '0803';

    case Code0804 = '0804';

    case Code0805 = '0805';

    case Code0806 = '0806';

    case Code0807 = '0807';

    case Code0809 = '0809';

    case Code0911 = '0911';

    case Code0919 = '0919';

    case Code0990 = '0990';

    case Code1011 = '1011';

    case Code1012 = '1012';

    case Code1090 = '1090';

    case Code1111 = '1111';

    case Code1112 = '1112';

    case Code1113 = '1113';

    case Code1120 = '1120';

    case Code1131 = '1131';

    case Code1132 = '1132';

    case Code1133 = '1133';

    case Code1140 = '1140';

    case Code1150 = '1150';

    case Code1161 = '1161';

    case Code1162 = '1162';

    case Code1171 = '1171';

    case Code1172 = '1172';

    case Code1173 = '1173';

    case Code1174 = '1174';

    case Code1181 = '1181';

    case Code1182 = '1182';

    case Code1191 = '1191';

    case Code1192 = '1192';

    case Code1199 = '1199';

    case Code1211 = '1211';

    case Code1212 = '1212';

    case Code1213 = '1213';

    case Code1214 = '1214';

    case Code1220 = '1220';

    case Code1311 = '1311';

    case Code1312 = '1312';

    case Code1313 = '1313';

    case Code1320 = '1320';

    case Code1331 = '1331';

    case Code1332 = '1332';

    case Code1333 = '1333';

    case Code1334 = '1334';

    case Code1340 = '1340';

    case Code1351 = '1351';

    case Code1352 = '1352';

    case Code1411 = '1411';

    case Code1412 = '1412';

    case Code1413 = '1413';

    case Code1491 = '1491';

    case Code1492 = '1492';

    case Code1493 = '1493';

    case Code1494 = '1494';

    case Code1499 = '1499';

    case Code1510 = '1510';

    case Code1521 = '1521';

    case Code1522 = '1522';

    case Code1523 = '1523';

    case Code1524 = '1524';

    case Code1529 = '1529';

    case Code1611 = '1611';

    case Code1612 = '1612';

    case Code1620 = '1620';

    case Code1701 = '1701';

    case Code1709 = '1709';

    case Code1811 = '1811';

    case Code1812 = '1812';

    case Code1813 = '1813';

    case Code1821 = '1821';

    case Code1829 = '1829';

    case Code1831 = '1831';

    case Code1832 = '1832';

    case Code1841 = '1841';

    case Code1842 = '1842';

    case Code1851 = '1851';

    case Code1852 = '1852';

    case Code1891 = '1891';

    case Code1892 = '1892';

    case Code1899 = '1899';

    case Code1911 = '1911';

    case Code1912 = '1912';

    case Code1913 = '1913';

    case Code1914 = '1914';

    case Code1915 = '1915';

    case Code1916 = '1916';

    case Code1919 = '1919';

    case Code1920 = '1920';

    case Code2010 = '2010';

    case Code2021 = '2021';

    case Code2029 = '2029';

    case Code2031 = '2031';

    case Code2032 = '2032';

    case Code2033 = '2033';

    case Code2034 = '2034';

    case Code2090 = '2090';

    case Code2110 = '2110';

    case Code2121 = '2121';

    case Code2122 = '2122';

    case Code2131 = '2131';

    case Code2132 = '2132';

    case Code2133 = '2133';

    case Code2139 = '2139';

    case Code2141 = '2141';

    case Code2142 = '2142';

    case Code2149 = '2149';

    case Code2210 = '2210';

    case Code2221 = '2221';

    case Code2222 = '2222';

    case Code2223 = '2223';

    case Code2224 = '2224';

    case Code2229 = '2229';

    case Code2231 = '2231';

    case Code2239 = '2239';

    case Code2240 = '2240';

    case Code2291 = '2291';

    case Code2292 = '2292';

    case Code2293 = '2293';

    case Code2299 = '2299';

    case Code2311 = '2311';

    case Code2312 = '2312';

    case Code2313 = '2313';

    case Code2319 = '2319';

    case Code2391 = '2391';

    case Code2392 = '2392';

    case Code2393 = '2393';

    case Code2394 = '2394';

    case Code2399 = '2399';

    case Code2411 = '2411';

    case Code2412 = '2412';

    case Code2419 = '2419';

    case Code2421 = '2421';

    case Code2422 = '2422';

    case Code2429 = '2429';

    case Code2431 = '2431';

    case Code2432 = '2432';

    case Code2439 = '2439';

    case Code2441 = '2441';

    case Code2449 = '2449';

    case Code2451 = '2451';

    case Code2452 = '2452';

    case Code2461 = '2461';

    case Code2462 = '2462';

    case Code2463 = '2463';

    case Code2469 = '2469';

    case Code2491 = '2491';

    case Code2499 = '2499';

    case Code2511 = '2511';

    case Code2512 = '2512';

    case Code2513 = '2513';

    case Code2519 = '2519';

    case Code2591 = '2591';

    case Code2592 = '2592';

    case Code2599 = '2599';

    case Code2611 = '2611';

    case Code2612 = '2612';

    case Code2619 = '2619';

    case Code2620 = '2620';

    case Code2630 = '2630';

    case Code2640 = '2640';

    case Code2700 = '2700';

    case Code2811 = '2811';

    case Code2812 = '2812';

    case Code2911 = '2911';

    case Code2919 = '2919';

    case Code2921 = '2921';

    case Code2922 = '2922';

    case Code3011 = '3011';

    case Code3019 = '3019';

    case Code3020 = '3020';

    case Code3101 = '3101';

    case Code3109 = '3109';

    case Code3211 = '3211';

    case Code3212 = '3212';

    case Code3221 = '3221';

    case Code3222 = '3222';

    case Code3223 = '3223';

    case Code3224 = '3224';

    case Code3231 = '3231';

    case Code3232 = '3232';

    case Code3233 = '3233';

    case Code3234 = '3234';

    case Code3239 = '3239';

    case Code3241 = '3241';

    case Code3242 = '3242';

    case Code3243 = '3243';

    case Code3244 = '3244';

    case Code3245 = '3245';

    case Code3291 = '3291';

    case Code3292 = '3292';

    case Code3299 = '3299';

    case Code3311 = '3311';

    case Code3312 = '3312';

    case Code3319 = '3319';

    case Code3321 = '3321';

    case Code3322 = '3322';

    case Code3323 = '3323';

    case Code3331 = '3331';

    case Code3332 = '3332';

    case Code3339 = '3339';

    case Code3411 = '3411';

    case Code3419 = '3419';

    case Code3491 = '3491';

    case Code3492 = '3492';

    case Code3493 = '3493';

    case Code3494 = '3494';

    case Code3499 = '3499';

    case Code3501 = '3501';

    case Code3502 = '3502';

    case Code3503 = '3503';

    case Code3504 = '3504';

    case Code3505 = '3505';

    case Code3601 = '3601';

    case Code3602 = '3602';

    case Code3603 = '3603';

    case Code3604 = '3604';

    case Code3605 = '3605';

    case Code3606 = '3606';

    case Code3609 = '3609';

    case Code3711 = '3711';

    case Code3712 = '3712';

    case Code3720 = '3720';

    case Code3731 = '3731';

    case Code3732 = '3732';

    case Code3733 = '3733';

    case Code3734 = '3734';

    case Code3735 = '3735';

    case Code3736 = '3736';

    case Code3739 = '3739';

    case Code3800 = '3800';

    case Code3911 = '3911';

    case Code3912 = '3912';

    case Code3913 = '3913';

    case Code3921 = '3921';

    case Code3922 = '3922';

    case Code4000 = '4000';

    case Code4110 = '4110';

    case Code4121 = '4121';

    case Code4122 = '4122';

    case Code4123 = '4123';

    case Code4129 = '4129';

    case Code4211 = '4211';

    case Code4212 = '4212';

    case Code4213 = '4213';

    case Code4214 = '4214';

    case Code4221 = '4221';

    case Code4222 = '4222';

    case Code4229 = '4229';

    case Code4231 = '4231';

    case Code4232 = '4232';

    case Code4241 = '4241';

    case Code4242 = '4242';

    case Code4243 = '4243';

    case Code4244 = '4244';

    case Code4245 = '4245';

    case Code4251 = '4251';

    case Code4252 = '4252';

    case Code4253 = '4253';

    case Code4259 = '4259';

    case Code4260 = '4260';

    case Code4271 = '4271';

    case Code4272 = '4272';

    case Code4273 = '4273';

    case Code4274 = '4274';

    case Code4279 = '4279';

    case Code4310 = '4310';

    case Code4320 = '4320';

    case Code4400 = '4400';

    case Code4511 = '4511';

    case Code4512 = '4512';

    case Code4513 = '4513';

    case Code4520 = '4520';

    case Code4530 = '4530';

    case Code4610 = '4610';

    case Code4621 = '4621';

    case Code4622 = '4622';

    case Code4623 = '4623';

    case Code4710 = '4710';

    case Code4720 = '4720';

    case Code4810 = '4810';

    case Code4820 = '4820';

    case Code4900 = '4900';

    case Code5010 = '5010';

    case Code5021 = '5021';

    case Code5029 = '5029';

    case Code5101 = '5101';

    case Code5102 = '5102';

    case Code5211 = '5211';

    case Code5212 = '5212';

    case Code5219 = '5219';

    case Code5220 = '5220';

    case Code5291 = '5291';

    case Code5292 = '5292';

    case Code5299 = '5299';

    case Code5301 = '5301';

    case Code5309 = '5309';

    case Code5411 = '5411';

    case Code5412 = '5412';

    case Code5413 = '5413';

    case Code5414 = '5414';

    case Code5419 = '5419';

    case Code5420 = '5420';

    case Code5511 = '5511';

    case Code5512 = '5512';

    case Code5513 = '5513';

    case Code5514 = '5514';

    case Code5521 = '5521';

    case Code5522 = '5522';

    case Code5610 = '5610';

    case Code5621 = '5621';

    case Code5622 = '5622';

    case Code5700 = '5700';

    case Code5801 = '5801';

    case Code5802 = '5802';

    case Code5809 = '5809';

    case Code5910 = '5910';

    case Code5921 = '5921';

    case Code5922 = '5922';

    case Code6010 = '6010';

    case Code6020 = '6020';

    case Code6210 = '6210';

    case Code6221 = '6221';

    case Code6222 = '6222';

    case Code6223 = '6223';

    case Code6229 = '6229';

    case Code6230 = '6230';

    case Code6240 = '6240';

    case Code6310 = '6310';

    case Code6321 = '6321';

    case Code6322 = '6322';

    case Code6330 = '6330';

    case Code6411 = '6411';

    case Code6419 = '6419';

    case Code6420 = '6420';

    case Code6611 = '6611';

    case Code6619 = '6619';

    case Code6620 = '6620';

    case Code6631 = '6631';

    case Code6632 = '6632';

    case Code6639 = '6639';

    case Code6640 = '6640';

    case Code6711 = '6711';

    case Code6712 = '6712';

    case Code6720 = '6720';

    case Code6910 = '6910';

    case Code6921 = '6921';

    case Code6922 = '6922';

    case Code6923 = '6923';

    case Code6924 = '6924';

    case Code6925 = '6925';

    case Code6931 = '6931';

    case Code6932 = '6932';

    case Code6940 = '6940';

    case Code6950 = '6950';

    case Code6961 = '6961';

    case Code6962 = '6962';

    case Code6970 = '6970';

    case Code6991 = '6991';

    case Code6999 = '6999';

    case Code7000 = '7000';

    case Code7211 = '7211';

    case Code7212 = '7212';

    case Code7220 = '7220';

    case Code7291 = '7291';

    case Code7292 = '7292';

    case Code7293 = '7293';

    case Code7294 = '7294';

    case Code7299 = '7299';

    case Code7311 = '7311';

    case Code7312 = '7312';

    case Code7313 = '7313';

    case Code7320 = '7320';

    case Code7510 = '7510';

    case Code7520 = '7520';

    case Code7530 = '7530';

    case Code7504 = '7504';

    case Code7551 = '7551';

    case Code7552 = '7552';

    case Code7600 = '7600';

    case Code7711 = '7711';

    case Code7712 = '7712';

    case Code7713 = '7713';

    case Code7714 = '7714';

    case Code7719 = '7719';

    case Code7720 = '7720';

    case Code8010 = '8010';

    case Code8021 = '8021';

    case Code8022 = '8022';

    case Code8023 = '8023';

    case Code8024 = '8024';

    case Code8101 = '8101';

    case Code8102 = '8102';

    case Code8211 = '8211';

    case Code8212 = '8212';

    case Code8219 = '8219';

    case Code8220 = '8220';

    case Code8401 = '8401';

    case Code8402 = '8402';

    case Code8511 = '8511';

    case Code8512 = '8512';

    case Code8520 = '8520';

    case Code8531 = '8531';

    case Code8532 = '8532';

    case Code8533 = '8533';

    case Code8534 = '8534';

    case Code8539 = '8539';

    case Code8591 = '8591';

    case Code8599 = '8599';

    case Code8601 = '8601';

    case Code8609 = '8609';

    case Code8710 = '8710';

    case Code8790 = '8790';

    case Code8910 = '8910';

    case Code8921 = '8921';

    case Code8922 = '8922';

    case Code9001 = '9001';

    case Code9002 = '9002';

    case Code9003 = '9003';

    case Code9111 = '9111';

    case Code9112 = '9112';

    case Code9113 = '9113';

    case Code9114 = '9114';

    case Code9121 = '9121';

    case Code9129 = '9129';

    case Code9131 = '9131';

    case Code9139 = '9139';

    case Code9201 = '9201';

    case Code9202 = '9202';

    case Code9209 = '9209';

    case Code9411 = '9411';

    case Code9412 = '9412';

    case Code9419 = '9419';

    case Code9421 = '9421';

    case Code9422 = '9422';

    case Code9429 = '9429';

    case Code9491 = '9491';

    case Code9499 = '9499';

    case Code9511 = '9511';

    case Code9512 = '9512';

    case Code9520 = '9520';

    case Code9531 = '9531';

    case Code9532 = '9532';

    case Code9533 = '9533';

    case Code9534 = '9534';

    case Code9539 = '9539';

    case Code9540 = '9540';

    case Code9551 = '9551';

    case Code9552 = '9552';

    case Code9559 = '9559';

    case Code9601 = '9601';

    case Code9602 = '9602';

    case Code9603 = '9603';

    public function toDescription(): AnzsicDescription
    {
        return match ($this) {
            self::Code0111 => AnzsicDescription::NurseryProductionUnderCover,
            self::Code0112 => AnzsicDescription::NurseryProductionOutdoors,
            self::Code0113 => AnzsicDescription::TurfGrowing,
            self::Code0114 => AnzsicDescription::FloricultureProductionUnderCover,
            self::Code0115 => AnzsicDescription::FloricultureProductionOutdoors,
            self::Code0121 => AnzsicDescription::MushroomGrowing,
            self::Code0122 => AnzsicDescription::VegetableGrowingUnderCover,
            self::Code0123 => AnzsicDescription::VegetableGrowingOutdoors,
            self::Code0131 => AnzsicDescription::GrapeGrowing,
            self::Code0132 => AnzsicDescription::KiwifruitGrowing,
            self::Code0133 => AnzsicDescription::BerryFruitGrowing,
            self::Code0134 => AnzsicDescription::AppleAndPearGrowing,
            self::Code0135 => AnzsicDescription::StoneFruitGrowing,
            self::Code0136 => AnzsicDescription::CitrusFruitGrowing,
            self::Code0137 => AnzsicDescription::OliveGrowing,
            self::Code0139 => AnzsicDescription::OtherFruitAndTreeNutGrowing,
            self::Code0141 => AnzsicDescription::SheepFarmingSpecialised,
            self::Code0142 => AnzsicDescription::BeefCattleFarmingSpecialised,
            self::Code0143 => AnzsicDescription::BeefCattleFeedlotsSpecialised,
            self::Code0144 => AnzsicDescription::SheepBeefCattleFarming,
            self::Code0145 => AnzsicDescription::GrainSheepOrGrainBeefCattleFarming,
            self::Code0146 => AnzsicDescription::RiceGrowing,
            self::Code0149 => AnzsicDescription::OtherGrainGrowing,
            self::Code0151 => AnzsicDescription::SugarCaneGrowing,
            self::Code0152 => AnzsicDescription::CottonGrowing,
            self::Code0159 => AnzsicDescription::OtherCropGrowingNec,
            self::Code0160 => AnzsicDescription::DairyCattleFarming,
            self::Code0171 => AnzsicDescription::PoultryFarmingMeat,
            self::Code0172 => AnzsicDescription::PoultryFarmingEggs,
            self::Code0180 => AnzsicDescription::DeerFarming,
            self::Code0191 => AnzsicDescription::HorseFarming,
            self::Code0192 => AnzsicDescription::PigFarming,
            self::Code0193 => AnzsicDescription::Beekeeping,
            self::Code0199 => AnzsicDescription::OtherLivestockFarmingNec,
            self::Code0201 => AnzsicDescription::OffshoreLonglineAndRackAquaculture,
            self::Code0202 => AnzsicDescription::OffshoreCagedAquaculture,
            self::Code0203 => AnzsicDescription::OnshoreAquaculture,
            self::Code0301 => AnzsicDescription::Forestry,
            self::Code0302 => AnzsicDescription::Logging,
            self::Code0411 => AnzsicDescription::RockLobsterAndCrabPotting,
            self::Code0412 => AnzsicDescription::PrawnFishing,
            self::Code0413 => AnzsicDescription::LineFishing,
            self::Code0414 => AnzsicDescription::FishTrawlingSeiningAndNetting,
            self::Code0419 => AnzsicDescription::OtherFishing,
            self::Code0420 => AnzsicDescription::HuntingAndTrapping,
            self::Code0510 => AnzsicDescription::ForestrySupportServices,
            self::Code0521 => AnzsicDescription::CottonGinning,
            self::Code0522 => AnzsicDescription::ShearingServices,
            self::Code0529 => AnzsicDescription::OtherAgricultureAndFishingSupportServices,
            self::Code0600 => AnzsicDescription::CoalMining,
            self::Code0700 => AnzsicDescription::OilAndGasExtraction,
            self::Code0801 => AnzsicDescription::IronOreMining,
            self::Code0802 => AnzsicDescription::BauxiteMining,
            self::Code0803 => AnzsicDescription::CopperOreMining,
            self::Code0804 => AnzsicDescription::GoldOreMining,
            self::Code0805 => AnzsicDescription::MineralSandMining,
            self::Code0806 => AnzsicDescription::NickelOreMining,
            self::Code0807 => AnzsicDescription::SilverLeadZincOreMining,
            self::Code0809 => AnzsicDescription::OtherMetalOreMining,
            self::Code0911 => AnzsicDescription::GravelAndSandQuarrying,
            self::Code0919 => AnzsicDescription::OtherConstructionMaterialMining,
            self::Code0990 => AnzsicDescription::OtherNonMetallicMineralMiningAndQuarrying,
            self::Code1011 => AnzsicDescription::PetroleumExploration,
            self::Code1012 => AnzsicDescription::MineralExploration,
            self::Code1090 => AnzsicDescription::OtherMiningSupportServices,
            self::Code1111 => AnzsicDescription::MeatProcessing,
            self::Code1112 => AnzsicDescription::PoultryProcessing,
            self::Code1113 => AnzsicDescription::CuredMeatAndSmallgoodsMfg,
            self::Code1120 => AnzsicDescription::SeafoodProcessing,
            self::Code1131 => AnzsicDescription::MilkAndCreamProcessing,
            self::Code1132 => AnzsicDescription::IceCreamMfg,
            self::Code1133 => AnzsicDescription::CheeseAndOtherDairyProductMfg,
            self::Code1140 => AnzsicDescription::FruitAndVegetableProcessing,
            self::Code1150 => AnzsicDescription::OilAndFatMfg,
            self::Code1161 => AnzsicDescription::GrainMillProductMfg,
            self::Code1162 => AnzsicDescription::CerealPastaAndBakingMixMfg,
            self::Code1171 => AnzsicDescription::BreadMfgFactoryBased,
            self::Code1172 => AnzsicDescription::CakeAndPastryMfgFactoryBased,
            self::Code1173 => AnzsicDescription::BiscuitMfgFactoryBased,
            self::Code1174 => AnzsicDescription::BakeryProductMfgNonFactoryBased,
            self::Code1181 => AnzsicDescription::SugarMfg,
            self::Code1182 => AnzsicDescription::ConfectionaryMfg,
            self::Code1191 => AnzsicDescription::PotatoCornAndOtherCrispMfg,
            self::Code1192 => AnzsicDescription::PreparedAnimalAndBirdFeedManufacturing,
            self::Code1199 => AnzsicDescription::OtherFoodProductManufacturingNec,
            self::Code1211 => AnzsicDescription::SoftDrinkCordialAndSyrupMfg,
            self::Code1212 => AnzsicDescription::BeerMfg,
            self::Code1213 => AnzsicDescription::SpiritMfg,
            self::Code1214 => AnzsicDescription::WineAndOtherAlcoholicBeverageMfg,
            self::Code1220 => AnzsicDescription::CigaretteAndTobaccoProductMfg,
            self::Code1311 => AnzsicDescription::WoolScouring,
            self::Code1312 => AnzsicDescription::NaturalTextileMfg,
            self::Code1313 => AnzsicDescription::SyntheticTextileMfg,
            self::Code1320 => AnzsicDescription::LeatherTanningFurDressingAndLeatherProductMfg,
            self::Code1331 => AnzsicDescription::TextileFloorCoveringMfg,
            self::Code1332 => AnzsicDescription::RopeCordageAndTwineMfg,
            self::Code1333 => AnzsicDescription::CutAndSewnTextileProductMfg,
            self::Code1334 => AnzsicDescription::TextileFinishingAndOtherTextileProductMfg,
            self::Code1340 => AnzsicDescription::KnittedProductMfg,
            self::Code1351 => AnzsicDescription::ClothingMfg,
            self::Code1352 => AnzsicDescription::FootwearMfg,
            self::Code1411 => AnzsicDescription::LogSawmilling,
            self::Code1412 => AnzsicDescription::WoodChipping,
            self::Code1413 => AnzsicDescription::TimberResawingAndDressing,
            self::Code1491 => AnzsicDescription::PrefabricatedWoodenBuildingMfg,
            self::Code1492 => AnzsicDescription::WoodenStructuralFittingAndComponentMfg,
            self::Code1493 => AnzsicDescription::VeneerAndPlywoodMfg,
            self::Code1494 => AnzsicDescription::ReconstitutedWoodProductMfg,
            self::Code1499 => AnzsicDescription::OtherWoodProductMfgNec,
            self::Code1510 => AnzsicDescription::PulpPaperAndPaperboardMfg,
            self::Code1521 => AnzsicDescription::CorrugatedPaperboardAndPaperboardContainerMfg,
            self::Code1522 => AnzsicDescription::PaperBagMfg,
            self::Code1523 => AnzsicDescription::PaperStationeryMfg,
            self::Code1524 => AnzsicDescription::SanitaryPaperProductMfg,
            self::Code1529 => AnzsicDescription::OtherConvertedPaperProductMfg,
            self::Code1611 => AnzsicDescription::Printing,
            self::Code1612 => AnzsicDescription::PrintingSupportServices,
            self::Code1620 => AnzsicDescription::ReproductionOfRecordedMedia,
            self::Code1701 => AnzsicDescription::PetroleumRefiningAndPetroleumFuelMfg,
            self::Code1709 => AnzsicDescription::OtherPetroleumAndCoalProductMfg,
            self::Code1811 => AnzsicDescription::IndustrialGasMfg,
            self::Code1812 => AnzsicDescription::BasicOrganicChemicalMfg,
            self::Code1813 => AnzsicDescription::BasicInorganicChemicalMfg,
            self::Code1821 => AnzsicDescription::SyntheticResinAndSyntheticRubberMfg,
            self::Code1829 => AnzsicDescription::OtherBasicPolymerMfg,
            self::Code1831 => AnzsicDescription::FertiliserMfg,
            self::Code1832 => AnzsicDescription::PesticideMfg,
            self::Code1841 => AnzsicDescription::HumanPharmaceuticalAndMedicinalProductMfg,
            self::Code1842 => AnzsicDescription::VeterinaryPharmaceuticalAndMedicinalProductMfg,
            self::Code1851 => AnzsicDescription::CleaningCompoundMfg,
            self::Code1852 => AnzsicDescription::CosmeticAndToiletryPreparationMfg,
            self::Code1891 => AnzsicDescription::PhotographicChemicalProductMfg,
            self::Code1892 => AnzsicDescription::ExplosiveMfg,
            self::Code1899 => AnzsicDescription::OtherBasicChemicalProductMfgNec,
            self::Code1911 => AnzsicDescription::PolymerFilmAndSheetPackagingMaterialMfg,
            self::Code1912 => AnzsicDescription::RigidAndSemiRigidPolymerProductMfg,
            self::Code1913 => AnzsicDescription::PolymerFoamProductMfg,
            self::Code1914 => AnzsicDescription::TyreMfg,
            self::Code1915 => AnzsicDescription::AdhesiveMfg,
            self::Code1916 => AnzsicDescription::PaintAndCoatingsMfg,
            self::Code1919 => AnzsicDescription::OtherPolymerProductMfg,
            self::Code1920 => AnzsicDescription::NaturalRubberProductMfg,
            self::Code2010 => AnzsicDescription::GlassAndGlassProductMfg,
            self::Code2021 => AnzsicDescription::ClayBrickMfg,
            self::Code2029 => AnzsicDescription::OtherCeramicProductMfg,
            self::Code2031 => AnzsicDescription::CementAndLimeMfg,
            self::Code2032 => AnzsicDescription::PlasterProductMfg,
            self::Code2033 => AnzsicDescription::ReadyMixedConcreteMfg,
            self::Code2034 => AnzsicDescription::ConcreteProductMfg,
            self::Code2090 => AnzsicDescription::OtherNonMetallicMineralProductMfg,
            self::Code2110 => AnzsicDescription::IronSmeltingAndSteelMfg,
            self::Code2121 => AnzsicDescription::IronAndSteelCasting,
            self::Code2122 => AnzsicDescription::SteelPipeAndTubeMfg,
            self::Code2131 => AnzsicDescription::AluminaProduction,
            self::Code2132 => AnzsicDescription::AluminiumSmelting,
            self::Code2133 => AnzsicDescription::CopperSilverLeadAndZincSmeltingAndRefining,
            self::Code2139 => AnzsicDescription::OtherBasicNonFerrousMetalMfg,
            self::Code2141 => AnzsicDescription::NonFerrousMetalCasting,
            self::Code2142 => AnzsicDescription::AluminiumRollingDrawingExtruding,
            self::Code2149 => AnzsicDescription::OtherBasicNonFerrousMetalProductMfg,
            self::Code2210 => AnzsicDescription::IronAndSteelForging,
            self::Code2221 => AnzsicDescription::StructuralSteelFabricating,
            self::Code2222 => AnzsicDescription::PrefabricatedMetalBuildingMfg,
            self::Code2223 => AnzsicDescription::ArchitecturalAluminiumProductMfg,
            self::Code2224 => AnzsicDescription::MetalRoofAndGutteringMfgExceptAluminium,
            self::Code2229 => AnzsicDescription::OtherStructuralMetalProductMfg,
            self::Code2231 => AnzsicDescription::BoilerTankAndOtherHeavyGaugeMetalContainerMfg,
            self::Code2239 => AnzsicDescription::OtherMetalContainerMfg,
            self::Code2240 => AnzsicDescription::SheetMetalProductMfgExceptMetalStructuralAndContainerProducts,
            self::Code2291 => AnzsicDescription::SpringAndWireProductMfg,
            self::Code2292 => AnzsicDescription::NutBoltScrewAndRivetMfg,
            self::Code2293 => AnzsicDescription::MetalCoatingAndFinishing,
            self::Code2299 => AnzsicDescription::OtherFabricatedMetalProductMfgNec,
            self::Code2311 => AnzsicDescription::MotorVehicleMfg,
            self::Code2312 => AnzsicDescription::MotorVehicleBodyAndTrailerMfg,
            self::Code2313 => AnzsicDescription::AutomotiveElectricalComponentMfg,
            self::Code2319 => AnzsicDescription::OtherMotorVehiclePartsMfg,
            self::Code2391 => AnzsicDescription::ShipbuildingAndRepairServices,
            self::Code2392 => AnzsicDescription::BoatbuildingAndRepairServices,
            self::Code2393 => AnzsicDescription::RailwayRollingStockMfgAndRepairServices,
            self::Code2394 => AnzsicDescription::AircraftMfgAndRepairServices,
            self::Code2399 => AnzsicDescription::OtherTransportEquipmentMfgNec,
            self::Code2411 => AnzsicDescription::PhotographicOpticalAndOpthalmicEquipmentMfg,
            self::Code2412 => AnzsicDescription::MedicalAndSurgicalEquipmentMfg,
            self::Code2419 => AnzsicDescription::OtherProfessionalAndScientificEquipmentMfg,
            self::Code2421 => AnzsicDescription::ComputerAndElectronicOfficeEquipmentMfg,
            self::Code2422 => AnzsicDescription::CommunicationEquipmentMfg,
            self::Code2429 => AnzsicDescription::OtherElectronicEquipmentMfg,
            self::Code2431 => AnzsicDescription::ElectricCableAndWireMfg,
            self::Code2432 => AnzsicDescription::ElectricLightingEquipmentMfg,
            self::Code2439 => AnzsicDescription::OtherElectricalEquipmentMfg,
            self::Code2441 => AnzsicDescription::WhitewareApplianceMfg,
            self::Code2449 => AnzsicDescription::OtherDomesticApplianceMfg,
            self::Code2451 => AnzsicDescription::PumpAndCompressorMfg,
            self::Code2452 => AnzsicDescription::FixedSpaceHeatingCoolingVentilationEquipmentMfg,
            self::Code2461 => AnzsicDescription::AgriculturalMachineryAndEquipmentMfg,
            self::Code2462 => AnzsicDescription::MiningAndConstructionMachineryMfg,
            self::Code2463 => AnzsicDescription::MachineToolAndPartsMfg,
            self::Code2469 => AnzsicDescription::OtherSpecialisedMachineryAndEquipmentMfg,
            self::Code2491 => AnzsicDescription::LiftingAndMaterialHandlingEquipmentMfg,
            self::Code2499 => AnzsicDescription::OtherMachineryAndEquipmentMfgNec,
            self::Code2511 => AnzsicDescription::WoodenFurnitureAndUpholsteredSeatMfg,
            self::Code2512 => AnzsicDescription::MetalFurnitureMfg,
            self::Code2513 => AnzsicDescription::MattressMfg,
            self::Code2519 => AnzsicDescription::OtherFurnitureMfg,
            self::Code2591 => AnzsicDescription::JewelleryAndSilverwareMfg,
            self::Code2592 => AnzsicDescription::ToySportingAndRecreationalProductMfg,
            self::Code2599 => AnzsicDescription::OtherMfgNec,
            self::Code2611 => AnzsicDescription::FossilFuelElectricityGeneration,
            self::Code2612 => AnzsicDescription::HydroElectricityGeneration,
            self::Code2619 => AnzsicDescription::OtherElectricityGeneration,
            self::Code2620 => AnzsicDescription::ElectricityTransmission,
            self::Code2630 => AnzsicDescription::ElectricityDistribution,
            self::Code2640 => AnzsicDescription::OnSellingElectricityAndElectricityMarketOperation,
            self::Code2700 => AnzsicDescription::GasSupply,
            self::Code2811 => AnzsicDescription::WaterSupply,
            self::Code2812 => AnzsicDescription::SewerageAndDrainageServices,
            self::Code2911 => AnzsicDescription::SolidWasteCollectionServices,
            self::Code2919 => AnzsicDescription::OtherWasteCollectionServices,
            self::Code2921 => AnzsicDescription::WasteTreatmentAndDisposalServices,
            self::Code2922 => AnzsicDescription::WasteRemediationAndMaterialsRecoveryServices,
            self::Code3011 => AnzsicDescription::HouseConstruction,
            self::Code3019 => AnzsicDescription::OtherResidentialBuildingConstruction,
            self::Code3020 => AnzsicDescription::NonResidentialBuildingConstruction,
            self::Code3101 => AnzsicDescription::RoadAndBridgeConstruction,
            self::Code3109 => AnzsicDescription::OtherHeavyAndCivilEngineeringConstruction,
            self::Code3211 => AnzsicDescription::LandDevelopmentAndSubdivisions,
            self::Code3212 => AnzsicDescription::SitePreparationServices,
            self::Code3221 => AnzsicDescription::ConcretingServices,
            self::Code3222 => AnzsicDescription::BricklayingServices,
            self::Code3223 => AnzsicDescription::RoofingServices,
            self::Code3224 => AnzsicDescription::StructuralSteelErectionServices,
            self::Code3231 => AnzsicDescription::PlumbingServices,
            self::Code3232 => AnzsicDescription::ElectricalServices,
            self::Code3233 => AnzsicDescription::AirConditioningAndHeatingServices,
            self::Code3234 => AnzsicDescription::FireAndSecurityAlarmInstallationServices,
            self::Code3239 => AnzsicDescription::OtherBuildingInstallationServices,
            self::Code3241 => AnzsicDescription::PlasteringAndCeilingServices,
            self::Code3242 => AnzsicDescription::CarpentryServices,
            self::Code3243 => AnzsicDescription::TilingAndCarpetingServices,
            self::Code3244 => AnzsicDescription::PaintingAndDecoratingServices,
            self::Code3245 => AnzsicDescription::GlazingServices,
            self::Code3291 => AnzsicDescription::LandscapeConstructionServices,
            self::Code3292 => AnzsicDescription::HireOfConstructionMachineryWithOperator,
            self::Code3299 => AnzsicDescription::OtherConstructionServicesNec,
            self::Code3311 => AnzsicDescription::WoolWholesaling,
            self::Code3312 => AnzsicDescription::CerealGrainWholesaling,
            self::Code3319 => AnzsicDescription::OtherAgriculturalProductWholesaling,
            self::Code3321 => AnzsicDescription::PetroleumProductWholesaling,
            self::Code3322 => AnzsicDescription::MetalAndMineralWholesaling,
            self::Code3323 => AnzsicDescription::IndustrialAndAgriculturalChemicalProductWholesaling,
            self::Code3331 => AnzsicDescription::TimberWholesaling,
            self::Code3332 => AnzsicDescription::PlumbingGoodsWholesaling,
            self::Code3339 => AnzsicDescription::OtherHardwareGoodsWholesaling,
            self::Code3411 => AnzsicDescription::AgriculturalAndConstructionMachineryWholesaling,
            self::Code3419 => AnzsicDescription::OtherSpecialisedIndustrialMachineryAndEquipmentWholesaling,
            self::Code3491 => AnzsicDescription::ProfessionalAndScientificGoodsWholesaling,
            self::Code3492 => AnzsicDescription::ComputerAndComputerPeripheralWholesaling,
            self::Code3493 => AnzsicDescription::TelecommunicationGoodsWholesaling,
            self::Code3494 => AnzsicDescription::OtherElectricalAndElectronicGoodsWholesaling,
            self::Code3499 => AnzsicDescription::OtherMachineryAndEquipmentWholesalingNec,
            self::Code3501 => AnzsicDescription::CarWholesaling,
            self::Code3502 => AnzsicDescription::CommercialVehicleWholesaling,
            self::Code3503 => AnzsicDescription::TrailerAndOtherMotorVehicleWholesaling,
            self::Code3504 => AnzsicDescription::MotorVehicleNewPartsWholesaling,
            self::Code3505 => AnzsicDescription::MotorVehicleDismantlingAndUsedPartsWholesaling,
            self::Code3601 => AnzsicDescription::GeneralLineGroceryWholesaling,
            self::Code3602 => AnzsicDescription::MeatPoultryAndSmallgoodsWholesaling,
            self::Code3603 => AnzsicDescription::DairyProduceWholesaling,
            self::Code3604 => AnzsicDescription::FishAndSeafoodWholesaling,
            self::Code3605 => AnzsicDescription::FruitAndVegetableWholesaling,
            self::Code3606 => AnzsicDescription::LiquorAndTobaccoProductWholesaling,
            self::Code3609 => AnzsicDescription::OtherGroceryWholesaling,
            self::Code3711 => AnzsicDescription::TextileProductWholesaling,
            self::Code3712 => AnzsicDescription::ClothingAndFootwearWholesaling,
            self::Code3720 => AnzsicDescription::PharmaceuticalAndToiletryGoodsWholesaling,
            self::Code3731 => AnzsicDescription::FurnitureAndFloorCoveringsWholesaling,
            self::Code3732 => AnzsicDescription::JewelleryAndWatchWholesaling,
            self::Code3733 => AnzsicDescription::KitchenAndDiningwareWholesaling,
            self::Code3734 => AnzsicDescription::ToyAndSportingGoodsWholesaling,
            self::Code3735 => AnzsicDescription::BookAndMagazineWholesaling,
            self::Code3736 => AnzsicDescription::PaperProductWholesaling,
            self::Code3739 => AnzsicDescription::OtherGoodsWholesalingNec,
            self::Code3800 => AnzsicDescription::CommissionBasedWholesaling,
            self::Code3911 => AnzsicDescription::CarRetailing,
            self::Code3912 => AnzsicDescription::MotorCycleRetailing,
            self::Code3913 => AnzsicDescription::TrailerAndOtherMotorVehicleRetailing,
            self::Code3921 => AnzsicDescription::MotorVehiclePartsRetailing,
            self::Code3922 => AnzsicDescription::TyreRetailing,
            self::Code4000 => AnzsicDescription::FuelRetailing,
            self::Code4110 => AnzsicDescription::SupermarketAndGroceryStores,
            self::Code4121 => AnzsicDescription::FreshMeatFishAndPoultryRetailing,
            self::Code4122 => AnzsicDescription::FruitAndVegetableRetailing,
            self::Code4123 => AnzsicDescription::LiquorRetailing,
            self::Code4129 => AnzsicDescription::OtherSpecialisedFoodRetailing,
            self::Code4211 => AnzsicDescription::FurnitureRetailing,
            self::Code4212 => AnzsicDescription::FloorCoveringsRetailing,
            self::Code4213 => AnzsicDescription::HousewareRetailing,
            self::Code4214 => AnzsicDescription::ManchesterAndOtherTextileGoodsRetailing,
            self::Code4221 => AnzsicDescription::ElectricalElectronicAndGasApplianceRetailing,
            self::Code4222 => AnzsicDescription::ComputerAndComputerPeripheralRetailing,
            self::Code4229 => AnzsicDescription::OtherElectricalAndElectronicGoodsRetailing,
            self::Code4231 => AnzsicDescription::HardwareAndBuildingSuppliesRetailing,
            self::Code4232 => AnzsicDescription::GardenSuppliesRetailing,
            self::Code4241 => AnzsicDescription::SportAndCampingEquipmentRetailing,
            self::Code4242 => AnzsicDescription::EntertainmentMediaRetailing,
            self::Code4243 => AnzsicDescription::ToyAndGameRetailing,
            self::Code4244 => AnzsicDescription::NewspaperAndBookRetailing,
            self::Code4245 => AnzsicDescription::MarineEquipmentRetailing,
            self::Code4251 => AnzsicDescription::ClothingRetailing,
            self::Code4252 => AnzsicDescription::FootwearRetailing,
            self::Code4253 => AnzsicDescription::WatchAndJewelleryRetailing,
            self::Code4259 => AnzsicDescription::OtherPersonalAccessoryRetailing,
            self::Code4260 => AnzsicDescription::DepartmentStores,
            self::Code4271 => AnzsicDescription::PharmaceuticalCosmeticAndToiletryGoodsRetailing,
            self::Code4272 => AnzsicDescription::StationeryGoodsRetailing,
            self::Code4273 => AnzsicDescription::AntiqueAndUsedGoodsRetailing,
            self::Code4274 => AnzsicDescription::FlowerRetailing,
            self::Code4279 => AnzsicDescription::OtherStoreBasedRetailingNec,
            self::Code4310 => AnzsicDescription::NonStoreRetailing,
            self::Code4320 => AnzsicDescription::RetailCommissionBasedBuyingAndOrSelling,
            self::Code4400 => AnzsicDescription::Accommodation,
            self::Code4511 => AnzsicDescription::CafesAndRestaurants,
            self::Code4512 => AnzsicDescription::TakeawayFoodServices,
            self::Code4513 => AnzsicDescription::CateringServices,
            self::Code4520 => AnzsicDescription::PubsTavernAndBars,
            self::Code4530 => AnzsicDescription::ClubsHospitality,
            self::Code4610 => AnzsicDescription::RoadFreightTransport,
            self::Code4621 => AnzsicDescription::InterurbanAndRuralBusTransport,
            self::Code4622 => AnzsicDescription::UrbanBusTransportIncludingTramway,
            self::Code4623 => AnzsicDescription::TaxiAndOtherRoadTransport,
            self::Code4710 => AnzsicDescription::RailFreightTransport,
            self::Code4720 => AnzsicDescription::RailPassengerTransport,
            self::Code4810 => AnzsicDescription::WaterFreightTransport,
            self::Code4820 => AnzsicDescription::WaterPassengerTransport,
            self::Code4900 => AnzsicDescription::AirAndSpaceTransport,
            self::Code5010 => AnzsicDescription::ScenicAndSightseeingTransport,
            self::Code5021 => AnzsicDescription::PipelineTransport,
            self::Code5029 => AnzsicDescription::OtherTransportNec,
            self::Code5101 => AnzsicDescription::PostalServices,
            self::Code5102 => AnzsicDescription::CourierPickUpAndDeliveryServices,
            self::Code5211 => AnzsicDescription::StevedoringServices,
            self::Code5212 => AnzsicDescription::PortAndWaterTransportTerminalOperations,
            self::Code5219 => AnzsicDescription::OtherWaterTransportSupportServices,
            self::Code5220 => AnzsicDescription::AirportOperationsAndOtherAirTransportSupportServices,
            self::Code5291 => AnzsicDescription::CustomsAgencyServices,
            self::Code5292 => AnzsicDescription::FreightForwardingServices,
            self::Code5299 => AnzsicDescription::OtherTransportSupportServicesNec,
            self::Code5301 => AnzsicDescription::GrainStorageServices,
            self::Code5309 => AnzsicDescription::OtherWarehousingAndStorageServices,
            self::Code5411 => AnzsicDescription::NewspaperPublishing,
            self::Code5412 => AnzsicDescription::MagazineAndOtherPeriodicalPublishing,
            self::Code5413 => AnzsicDescription::BookPublishing,
            self::Code5414 => AnzsicDescription::DirectoryAndMailingListPublishing,
            self::Code5419 => AnzsicDescription::OtherPublishingExceptSoftwareMusicAndInternet,
            self::Code5420 => AnzsicDescription::SoftwarePublishing,
            self::Code5511 => AnzsicDescription::MotionPictureAndVideoProduction,
            self::Code5512 => AnzsicDescription::MotionPictureAndVideoDistribution,
            self::Code5513 => AnzsicDescription::MotionPictureExhibition,
            self::Code5514 => AnzsicDescription::PostProductionServicesAndOtherMotionPictureAndVideoActivities,
            self::Code5521 => AnzsicDescription::MusicPublishing,
            self::Code5522 => AnzsicDescription::MusicAndOtherSoundRecordingActivities,
            self::Code5610 => AnzsicDescription::RadioBroadcasting,
            self::Code5621 => AnzsicDescription::FreeToAirTelevisionBroadcasting,
            self::Code5622 => AnzsicDescription::CableAndOtherSubscriptionBroadcasting,
            self::Code5700 => AnzsicDescription::InternetPublishingAndBroadcasting,
            self::Code5801 => AnzsicDescription::WiredTelecommunicationsNetworkOperations,
            self::Code5802 => AnzsicDescription::OtherTelecommunicationsNetworkOperations,
            self::Code5809 => AnzsicDescription::OtherTelecommunicationsServices,
            self::Code5910 => AnzsicDescription::InternetServiceProvidersAndWebSearchPortals,
            self::Code5921 => AnzsicDescription::DataProcessingAndWebHostingServices,
            self::Code5922 => AnzsicDescription::ElectronicInformationStorageServices,
            self::Code6010 => AnzsicDescription::LibrariesAndArchives,
            self::Code6020 => AnzsicDescription::OtherInformationServices,
            self::Code6210 => AnzsicDescription::CentralBanking,
            self::Code6221 => AnzsicDescription::Banking,
            self::Code6222 => AnzsicDescription::BuildingSocietyOperation,
            self::Code6223 => AnzsicDescription::CreditUnionOperation,
            self::Code6229 => AnzsicDescription::OtherDepositoryFinancialIntermediation,
            self::Code6230 => AnzsicDescription::NonDepositoryFinancing,
            self::Code6240 => AnzsicDescription::FinancialAssetInvesting,
            self::Code6310 => AnzsicDescription::LifeInsurance,
            self::Code6321 => AnzsicDescription::HealthInsurance,
            self::Code6322 => AnzsicDescription::GeneralInsurance,
            self::Code6330 => AnzsicDescription::SuperannuationFunds,
            self::Code6411 => AnzsicDescription::FinancialAssetBrokingServices,
            self::Code6419 => AnzsicDescription::OtherAuxiliaryFinanceAndInvestmentServices,
            self::Code6420 => AnzsicDescription::AuxiliaryInsuranceServices,
            self::Code6611 => AnzsicDescription::PassengerCarRentalAndHiring,
            self::Code6619 => AnzsicDescription::OtherMotorVehicleAndTransportEquipmentRentalAndHiring,
            self::Code6620 => AnzsicDescription::FarmAnimalsAndBloodstockLeasing,
            self::Code6631 => AnzsicDescription::HeavyMachineryAndScaffoldingRentalAndHiring,
            self::Code6632 => AnzsicDescription::VideoAndOtherElectronicMediaRentalAndHiring,
            self::Code6639 => AnzsicDescription::OtherGoodsAndEquipmentRentalAndHiringNec,
            self::Code6640 => AnzsicDescription::NonFinancialIntangibleAssetsExceptCopyrightsLeasing,
            self::Code6711 => AnzsicDescription::ResidentialPropertyOperators,
            self::Code6712 => AnzsicDescription::NonResidentialPropertyOperators,
            self::Code6720 => AnzsicDescription::RealEstateServices,
            self::Code6910 => AnzsicDescription::ScientificResearchServices,
            self::Code6921 => AnzsicDescription::ArchitecturalServices,
            self::Code6922 => AnzsicDescription::SurveyingAndMappingServices,
            self::Code6923 => AnzsicDescription::EngineeringDesignAndEngineeringConsultingServices,
            self::Code6924 => AnzsicDescription::OtherSpecialisedDesignServices,
            self::Code6925 => AnzsicDescription::ScientificTestingAndAnalysisServices,
            self::Code6931 => AnzsicDescription::LegalServices,
            self::Code6932 => AnzsicDescription::AccountingServices,
            self::Code6940 => AnzsicDescription::AdvertisingServices,
            self::Code6950 => AnzsicDescription::MarketResearchAndStatisticalServices,
            self::Code6961 => AnzsicDescription::CorporateHeadOfficeManagementServices,
            self::Code6962 => AnzsicDescription::ManagementAdviceAndRelatedConsultingServices,
            self::Code6970 => AnzsicDescription::VeterinaryServices,
            self::Code6991 => AnzsicDescription::ProfessionalPhotographicServices,
            self::Code6999 => AnzsicDescription::OtherProfessionalScientificAndTechnicalServicesNec,
            self::Code7000 => AnzsicDescription::ComputerSystemDesignAndRelatedServices,
            self::Code7211 => AnzsicDescription::EmploymentPlacementAndRecruitmentServices,
            self::Code7212 => AnzsicDescription::LabourSupplyServices,
            self::Code7220 => AnzsicDescription::TravelAgencyServiceAndTourArrangementServices,
            self::Code7291 => AnzsicDescription::OfficeAdministrativeServices,
            self::Code7292 => AnzsicDescription::DocumentPreparationServices,
            self::Code7293 => AnzsicDescription::CreditReportingAndDebtCollectionServices,
            self::Code7294 => AnzsicDescription::CallCentreOperation,
            self::Code7299 => AnzsicDescription::OtherAdministrativeServicesNec,
            self::Code7311 => AnzsicDescription::BuildingAndOtherIndustrialCleaningServices,
            self::Code7312 => AnzsicDescription::BuildingPestControlServices,
            self::Code7313 => AnzsicDescription::GardeningServices,
            self::Code7320 => AnzsicDescription::PackagingServices,
            self::Code7510 => AnzsicDescription::CentralGovernmentAdministration,
            self::Code7520 => AnzsicDescription::StateGovernmentAdministration,
            self::Code7530 => AnzsicDescription::LocalGovernmentAdministration,
            self::Code7504 => AnzsicDescription::Justice,
            self::Code7551 => AnzsicDescription::DomesticGovernmentRepresentation,
            self::Code7552 => AnzsicDescription::ForeignGovernmentRepresentation,
            self::Code7600 => AnzsicDescription::Defence,
            self::Code7711 => AnzsicDescription::PoliceServices,
            self::Code7712 => AnzsicDescription::InvestigationAndSecurityServices,
            self::Code7713 => AnzsicDescription::FireProtectionAndOtherEmergencyServices,
            self::Code7714 => AnzsicDescription::CorrectionalAndDetentionServices,
            self::Code7719 => AnzsicDescription::OtherPublicOrderAndSafetyServices,
            self::Code7720 => AnzsicDescription::RegulatoryServices,
            self::Code8010 => AnzsicDescription::PreschoolEducation,
            self::Code8021 => AnzsicDescription::PrimaryEducation,
            self::Code8022 => AnzsicDescription::SecondaryEducation,
            self::Code8023 => AnzsicDescription::CombinedPrimaryAndSecondaryEducation,
            self::Code8024 => AnzsicDescription::SpecialSchoolEducation,
            self::Code8101 => AnzsicDescription::TechnicalAndVocationalEducationAndTraining,
            self::Code8102 => AnzsicDescription::HigherEducation,
            self::Code8211 => AnzsicDescription::SportsAndPhysicalRecreationInstruction,
            self::Code8212 => AnzsicDescription::ArtsEducation,
            self::Code8219 => AnzsicDescription::AdultCommunityAndOtherEducationNec,
            self::Code8220 => AnzsicDescription::EducationalSupportServices,
            self::Code8401 => AnzsicDescription::HospitalsExceptPsychiatricHospitals,
            self::Code8402 => AnzsicDescription::PsychiatricHospitals,
            self::Code8511 => AnzsicDescription::GeneralPracticeMedicalServices,
            self::Code8512 => AnzsicDescription::SpecialistMedicalServices,
            self::Code8520 => AnzsicDescription::PathologyAndDiagnosticImagingServices,
            self::Code8531 => AnzsicDescription::DentalServices,
            self::Code8532 => AnzsicDescription::OptometryAndOpticalDispensing,
            self::Code8533 => AnzsicDescription::PhysiotherapyServices,
            self::Code8534 => AnzsicDescription::ChiropracticAndOsteopathicServices,
            self::Code8539 => AnzsicDescription::OtherAlliedHealthServices,
            self::Code8591 => AnzsicDescription::AmbulanceServices,
            self::Code8599 => AnzsicDescription::OtherHealthCareServicesNec,
            self::Code8601 => AnzsicDescription::AgedCareResidentialServices,
            self::Code8609 => AnzsicDescription::OtherResidentialCareServices,
            self::Code8710 => AnzsicDescription::ChildCareServices,
            self::Code8790 => AnzsicDescription::OtherSocialAssistanceServices,
            self::Code8910 => AnzsicDescription::MuseumOperation,
            self::Code8921 => AnzsicDescription::ZoologicalAndBotanicalGardensOperation,
            self::Code8922 => AnzsicDescription::NatureReservesAndConservationParksOperation,
            self::Code9001 => AnzsicDescription::PerformingArtsOperation,
            self::Code9002 => AnzsicDescription::CreativeArtistsMusiciansWritersAndPerformers,
            self::Code9003 => AnzsicDescription::PerformingArtsVenueOperation,
            self::Code9111 => AnzsicDescription::HealthAndFitnessCentresAndGymnasiaOperation,
            self::Code9112 => AnzsicDescription::SportsAndPhysicalRecreationClubsAndSportsProfessionals,
            self::Code9113 => AnzsicDescription::SportsAndPhysicalRecreationVenuesGroundsAndFacilitiesOperation,
            self::Code9114 => AnzsicDescription::SportsAndPhysicalRecreationAdministrativeService,
            self::Code9121 => AnzsicDescription::HorseAndDogRacingAdministrationAndTrackOperations,
            self::Code9129 => AnzsicDescription::OtherHorseAndDogRacingActivities,
            self::Code9131 => AnzsicDescription::AmusementParksAndCentresOperation,
            self::Code9139 => AnzsicDescription::AmusementAndOtherRecreationalActivitiesNec,
            self::Code9201 => AnzsicDescription::CasinoOperation,
            self::Code9202 => AnzsicDescription::LotteryOperation,
            self::Code9209 => AnzsicDescription::OtherGamblingActivities,
            self::Code9411 => AnzsicDescription::AutomotiveElectricalServices,
            self::Code9412 => AnzsicDescription::AutomotiveBodyPaintAndInteriorRepair,
            self::Code9419 => AnzsicDescription::OtherAutomotiveRepairAndMaintenance,
            self::Code9421 => AnzsicDescription::DomesticApplianceAndRepairAndMaintenance,
            self::Code9422 => AnzsicDescription::ElectronicExceptDomesticApplianceAndPrecisionEquipmentRepairAndMaintenance,
            self::Code9429 => AnzsicDescription::OtherMachineryAndEquipmentRepairMaintenance,
            self::Code9491 => AnzsicDescription::ClothingAndFootwearRepair,
            self::Code9499 => AnzsicDescription::OtherRepairAndMaintenanceNec,
            self::Code9511 => AnzsicDescription::HairdressingAndBeautyServices,
            self::Code9512 => AnzsicDescription::DietAndWeightReductionCentreOperation,
            self::Code9520 => AnzsicDescription::FuneralCrematoriumAndCemeteryServices,
            self::Code9531 => AnzsicDescription::LaundryAndDryCleaningServices,
            self::Code9532 => AnzsicDescription::PhotographicFilmProcessing,
            self::Code9533 => AnzsicDescription::ParkingServices,
            self::Code9534 => AnzsicDescription::BrothelKeepingAndProstitutionServices,
            self::Code9539 => AnzsicDescription::OtherPersonalServicesNec,
            self::Code9540 => AnzsicDescription::ReligiousServices,
            self::Code9551 => AnzsicDescription::BusinessAndProfessionalAssociationServices,
            self::Code9552 => AnzsicDescription::LabourAssociationServices,
            self::Code9559 => AnzsicDescription::OtherInterestGroupServicesNec,
            self::Code9601 => AnzsicDescription::PrivateHouseholdsEmployingStaff,
            self::Code9602 => AnzsicDescription::UndifferentiatedGoodsProducingActivitiesOfPrivateHouseholdsForOwnUse,
            self::Code9603 => AnzsicDescription::UndifferentiatedServiceProducingActivitiesOfPrivateHouseholdsForOwnUse,
            default => new RuntimeException('Unable to map ANZSIC code to description.')
        };
    }
}
