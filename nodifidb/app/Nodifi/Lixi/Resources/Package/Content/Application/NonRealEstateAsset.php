<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\FinancialTransactionType;
use App\Nodifi\Lixi\Enum\NonRealEstateAssetType;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\AgriculturalAsset;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\Aircraft;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\CleaningEquipment;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\ContractDetails;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\EarthMovingMiningAndConstruction;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\EstimatedValue;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\FinancialAsset;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\HospitalityAndLeisure;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\ItAndAvEquipment;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\MaterialsHandlingAndLifting;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\MedicalEquipment;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\MobileComputing;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\MotorVehicle;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\OfficeEquipment;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\OtherAsset;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\PlantEquipmentAndIndustrial;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\PPSR;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\ToolsOfTrade;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\Watercraft;
use App\Nodifi\Lixi\Resources\PercentOwned;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class NonRealEstateAsset extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $assetReferenceNumber;

    public ?FinancialTransactionType $financialTransactionType;

    public ?NonRealEstateAssetType $type;

    public ?AgriculturalAsset $agriculturalAsset;

    public ?Aircraft $aircraft;

    public ?CleaningEquipment $cleaningEquipment;

    public ?ContractDetails $contractDetails;

    public ?EarthMovingMiningAndConstruction $earthMovingMiningAndConstruction;

    public ?EstimatedValue $estimatedValue;

    public ?FinancialAsset $financialAsset;

    public ?HospitalityAndLeisure $hospitalityAndLeisure;

    public ?ItAndAvEquipment $ITAndAVEquipment;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Insurance[]|null */
    public ?array $insurance;

    public ?MaterialsHandlingAndLifting $materialsHandlingAndLifting;

    public ?MedicalEquipment $medicalEquipment;

    public ?MobileComputing $mobileComputing;

    public ?MotorVehicle $motorVehicle;

    public ?OfficeEquipment $officeEquipment;

    public ?OtherAsset $otherAsset;

    public ?PPSR $PPSR;

    public ?PercentOwned $percentOwned;

    public ?PlantEquipmentAndIndustrial $plantEquipmentAndIndustrial;

    public ?ToolsOfTrade $toolsOfTrade;

    public ?Watercraft $watercraft;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'financialTransactionType' => FinancialTransactionType::tryFrom(data_get($parameters, 'financialTransactionType')),
            'type' => NonRealEstateAssetType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
