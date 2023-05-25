<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class FinancedGoodsType extends DataTransferObject
{
    public string $UniqueID;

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

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
