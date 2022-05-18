<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\AssetTransaction;
use App\Nodifi\Lixi\Enum\FinancialTransactionType;
use App\Nodifi\Lixi\Enum\NonRealEstateAssetType;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\AgriculturalAsset;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\Aircraft;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\Business;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\CleaningEquipment;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\ContractDetails;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\EarthMovingMiningAndConstruction;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\EstimatedValue;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\FinancialAsset;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\HospitalityAndLeisure;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\ITAndAVEquipment;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\Licence;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\MaterialsHandlingAndLifting;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\MedicalEquipment;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\MobileComputing;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\MotorVehicle;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\OfficeEquipment;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\OtherAsset;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\PPSR;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\PlantEquipmentAndIndustrial;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\ToolsOfTrade;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\WaterRights;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\Watercraft;
use App\Nodifi\Lixi\Resources\Types\PercentOwned;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class NonRealEstateAsset extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_CustomerTransactionAnalysis;

    public ?string $x_VendorTaxInvoice;

    /** @var float|int|null */
    public $amountToBeReduced;

    public ?AgriculturalAsset $agriculturalAsset;

    public ?Aircraft $aircraft;

    public ?AssetTransaction $transaction;

    public ?Business $business;

    public ?CleaningEquipment $cleaningEquipment;

    public ?ContractDetails $contractDetails;

    public ?EarthMovingMiningAndConstruction $earthMovingMiningAndConstruction;

    public ?EstimatedValue $estimatedValue;

    public ?FinancialAsset $financialAsset;

    public ?FinancialTransactionType $financialTransactionType;

    public ?HospitalityAndLeisure $hospitalityAndLeisure;

    public ?ITAndAVEquipment $ITAndAVEquipment;

    public ?Licence $licence;

    public ?MaterialsHandlingAndLifting $materialsHandlingAndLifting;

    public ?MedicalEquipment $medicalEquipment;

    public ?MobileComputing $mobileComputing;

    public ?MotorVehicle $motorVehicle;

    public ?NonRealEstateAssetType $type;

    public ?OfficeEquipment $officeEquipment;

    public ?OtherAsset $otherAsset;

    public ?PPSR $PPSR;

    public ?PercentOwned $percentOwned;

    public ?PlantEquipmentAndIndustrial $plantEquipmentAndIndustrial;

    public ?ToolsOfTrade $toolsOfTrade;

    public ?WaterRights $waterRights;

    public ?Watercraft $watercraft;

    public ?YesNo $contractOfSale;

    public ?YesNo $encumbered;

    public ?YesNo $lenderAssessmentRequired;

    public ?YesNo $primarySecurity;

    public ?YesNo $toBeReduced;

    public ?YesNo $toBeSold;

    public ?YesNo $toBeUsedAsSecurity;

    public ?YesNo $verified;

    public ?string $assetReferenceNumber;

    public ?string $lenderAssessmentReason;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\Encumbrance[]|null */
    public ?array $encumbrance;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\Insurance[]|null */
    public ?array $insurance;

    /** @var \App\Nodifi\Lixi\Resources\Types\FundsDisbursement[]|null */
    public ?array $fundsDisbursement;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'contractOfSale' => YesNo::tryFrom(data_get($parameters, 'contractOfSale')),
            'encumbered' => YesNo::tryFrom(data_get($parameters, 'encumbered')),
            'financialTransactionType' => FinancialTransactionType::tryFrom(data_get($parameters, 'financialTransactionType')),
            'lenderAssessmentRequired' => YesNo::tryFrom(data_get($parameters, 'lenderAssessmentRequired')),
            'primarySecurity' => YesNo::tryFrom(data_get($parameters, 'primarySecurity')),
            'toBeReduced' => YesNo::tryFrom(data_get($parameters, 'toBeReduced')),
            'toBeSold' => YesNo::tryFrom(data_get($parameters, 'toBeSold')),
            'toBeUsedAsSecurity' => YesNo::tryFrom(data_get($parameters, 'toBeUsedAsSecurity')),
            'transaction' => AssetTransaction::tryFrom(data_get($parameters, 'transaction')),
            'type' => NonRealEstateAssetType::tryFrom(data_get($parameters, 'type')),
            'verified' => YesNo::tryFrom(data_get($parameters, 'verified')),
        ]));
    }
}
