<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Purchase;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

final class FinancedGoodsType extends DataTransferObject
{
    public ?MotorVehiclesType $motorVehicles;

    public ?CarsType $cars;

    public ?AgriculturalsType $agriculturals;

    public ?GeneralPlantEquipmentsType $generalPlantEquipments;

    public ?AircraftsType $aircrafts;

    public ?OtherFinancedGoodsType $otherFinancedGoods;

    public ?IPFFinancedPoliciesType $IPFFinancedPolicies;

    public ?CleaningFinancedGoodsType $cleaningFinancedGoods;

    public ?EarthMovingFinancedGoodsType $earthMovingFinancedGoods;

    public ?FinancialAssetFinancedGoodsType $financialAssetFinancedGoods;

    public ?HospitalityFinancedGoodsType $hospitalityFinancedGoods;

    public ?ITandAVFinancedGoodsType $ITandAVFinancedGoods;

    public ?MaterialHandlingFinancedGoodsType $materialHandlingFinancedGoods;

    public ?MedicalFinancedGoodsType $medicalFinancedGoods;

    public ?MobileComputingFinancedGoodsType $mobileComputingFinancedGoods;

    public ?OfficeEquipmentFinancedGoodsType $officeEquipmentFinancedGoods;

    public ?ToolsOfTradeFinancedGoodsType $toolsOfTradeFinancedGoods;

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\Purchase>  $purchases
     */
    public static function fromPurchases(Collection $purchases): self
    {
        // Group all the purchases by their kind to the corresponding FinancedGoodType object,
        // then map the grouped purchases onto their corresponding and initalise the object.
        return new self($purchases->groupBy(
            fn (Purchase $purchase) => match (Enum\FinancedGoodType::fromNodifi($purchase->kind_id)) {
                Enum\FinancedGoodType::MotorVehicleAndTransport => MotorVehiclesType::class,
                Enum\FinancedGoodType::MaterialsHandlingAndLifting => MaterialHandlingFinancedGoodsType::class,
                Enum\FinancedGoodType::EarthMovingMiningAndConstruction => EarthMovingFinancedGoodsType::class,
                Enum\FinancedGoodType::Agricultural => AgriculturalsType::class,
                Enum\FinancedGoodType::ITAndAVEquipment => ITandAVFinancedGoodsType::class,
                Enum\FinancedGoodType::PlantEquipmentAndIndustrial => GeneralPlantEquipmentsType::class,
                Enum\FinancedGoodType::Medical => MedicalFinancedGoodsType::class,
                Enum\FinancedGoodType::OfficeEquipment => OfficeEquipmentFinancedGoodsType::class,
                Enum\FinancedGoodType::Other => OtherFinancedGoodsType::class,
            }
        )->mapWithKeys(fn (Collection $purchases, string $key) => [
            self::resolveProperty($key) => $key::fromPurchases($purchases),
        ])->all());
    }

    public function toArray(): array
    {
        return array_filter(parent::toArray());
    }

    private static function resolveProperty(string $key): string
    {
        return Str::of($key)
            ->classBasename()
            ->unless(in_array($key, [
                IPFFinancedPoliciesType::class,
                ITandAVFinancedGoodsType::class,
            ]), fn (Stringable $key) => $key->camel())
            ->before('Type')
            ->toString();
    }
}
