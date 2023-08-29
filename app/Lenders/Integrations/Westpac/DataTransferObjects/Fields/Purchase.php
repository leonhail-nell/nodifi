<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Lenders\Integrations\Westpac\Contracts\SubFinancedGoodType;
use App\Lenders\Integrations\Westpac\Enum;
use Spatie\DataTransferObject\DataTransferObject;

class Purchase extends DataTransferObject implements BuildsFromAttributes
{
    public ?Enum\FinancedGoodType $financedGoodType;

    public ?SubFinancedGoodType $subFinancedGoodType;

    public static function fromAttribute(array $lender, array $parameters): DataTransferObject
    {
        return new static([
            'financedGoodType' => Enum\FinancedGoodType::tryFrom($lender['financedGoodType'] ?? ''),
            'subFinancedGoodType' => static::resolveSubFinancedGoodType($lender['subFinancedGoodType'] ?? ''),
        ]);
    }

    protected static function resolveSubFinancedGoodType(int|string $value): ?SubFinancedGoodType
    {
        foreach ([
            Enum\Aircraft\SubFinancedGoodType::class,
            Enum\Agricultural\SubFinancedGoodType::class,
            Enum\OtherFinancedGood\SubFinancedGoodType::class,
            Enum\ITandAVFinancedGood\SubFinancedGoodType::class,
            Enum\MedicalFinancedGood\SubFinancedGoodType::class,
            Enum\CleaningFinancedGood\SubFinancedGoodType::class,
            Enum\GeneralPlantEquipment\SubFinancedGoodType::class,
            Enum\EarthMovingFinancedGood\SubFinancedGoodType::class,
            Enum\HospitalityFinancedGood\SubFinancedGoodType::class,
            Enum\MotorVehicleCarExistLoan\SubFinancedGoodType::class,
            Enum\ToolsOfTradeFinancedGood\SubFinancedGoodType::class,
            Enum\FinancialAssetFinancedGood\SubFinancedGoodType::class,
            Enum\MobileComputingFinancedGood\SubFinancedGoodType::class,
            Enum\OfficeEquipmentFinancedGood\SubFinancedGoodType::class,
            Enum\MaterialHandlingFinancedGood\SubFinancedGoodType::class,
        ] as $enum) {
            if ($result = $enum::tryFrom($value)) {
                return $result;
            }
        }

        return null;
    }
}
