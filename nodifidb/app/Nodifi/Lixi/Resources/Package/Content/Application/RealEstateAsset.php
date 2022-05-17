<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\AssetTransaction;
use App\Nodifi\Lixi\Enum\DataSource;
use App\Nodifi\Lixi\Enum\Holding;
use App\Nodifi\Lixi\Enum\NrasConsortium;
use App\Nodifi\Lixi\Enum\Occupancy;
use App\Nodifi\Lixi\Enum\PrimaryPurposeRealEstateAsset;
use App\Nodifi\Lixi\Enum\PrimaryUsage;
use App\Nodifi\Lixi\Enum\RealEstateAssetStatus;
use App\Nodifi\Lixi\Enum\Remoteness;
use App\Nodifi\Lixi\Enum\ValuationProgram;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Commercial;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\ConstructionDetails;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\ContractDetails;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\EstimatedValue;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\HeritageListing;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Industrial;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\PropertyType;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Representation;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Residential;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\RestrictionOnUseOfLand;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Rural;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\VisitContact;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Zoning;
use App\Nodifi\Lixi\Resources\Types\PercentOwned;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RealEstateAsset extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_Address;

    public ?string $x_PropertyAgent;

    public ?AssetTransaction $transaction;

    public ?Commercial $commercial;

    public ?ConstructionDetails $constructionDetails;

    public ?ContractDetails $contractDetails;

    public ?DataSource $dataSource;

    public ?EstimatedValue $estimatedValue;

    public ?HeritageListing $heritageListing;

    public ?Holding $holding;

    public ?Industrial $industrial;

    public ?NrasConsortium $NRASConsortium;

    public ?Occupancy $occupancy;

    public ?PercentOwned $percentOwned;

    public ?PrimaryPurposeRealEstateAsset $primaryPurpose;

    public ?PrimaryUsage $primaryUsage;

    public ?PropertyType $propertyType;

    public ?RealEstateAssetStatus $status;

    public ?Remoteness $remoteness;

    public ?Representation $representation;

    public ?Residential $residential;

    public ?RestrictionOnUseOfLand $restrictionOnUseOfLand;

    public ?Rural $rural;

    public ?ValuationProgram $valuationProgram;

    public ?VisitContact $visitContact;

    public ?YesNo $NRASProperty;

    public ?YesNo $approvalInPrinciple;

    public ?YesNo $construction;

    public ?YesNo $contractOfSale;

    public ?YesNo $encumbered;

    public ?YesNo $innerCity;

    public ?YesNo $investmentPropertyLetter;

    public ?YesNo $legalRepresentation;

    public ?YesNo $multipleDwellings;

    public ?YesNo $onMarketTransaction;

    public ?YesNo $primarySecurity;

    public ?YesNo $purchaseUnderAOCWrap;

    public ?YesNo $toBeSold;

    public ?YesNo $toBeUsedAsSecurity;

    public ?YesNo $valuationRequired;

    public ?YesNo $verified;

    public ?Zoning $zoning;

    public ?int $populationSize;

    public ?string $primaryLandUse;

    public ?string $propertyID;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Encumbrance[]|null */
    public ?array $encumbrance;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\FutureRentalIncome[]|null */
    public ?array $futureRentalIncome;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Insurance[]|null */
    public ?array $insurance;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\PropertyExpense[]|null */
    public ?array $propertyExpense;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\PropertyFeatures[]|null */
    public ?array $propertyFeatures;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\RentalIncome[]|null */
    public ?array $rentalIncome;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Title[]|null */
    public ?array $title;

    /** @var \App\Nodifi\Lixi\Resources\Types\FundsDisbursement[]|null */
    public ?array $fundsDisbursement;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'NRASConsortium' => NrasConsortium::tryFrom(data_get($parameters, 'NRASConsortium')),
            'NRASProperty' => YesNo::tryFrom(data_get($parameters, 'NRASProperty')),
            'approvalInPrinciple' => YesNo::tryFrom(data_get($parameters, 'approvalInPrinciple')),
            'construction' => YesNo::tryFrom(data_get($parameters, 'construction')),
            'contractOfSale' => YesNo::tryFrom(data_get($parameters, 'contractOfSale')),
            'dataSource' => DataSource::tryFrom(data_get($parameters, 'dataSource')),
            'encumbered' => YesNo::tryFrom(data_get($parameters, 'encumbered')),
            'holding' => Holding::tryFrom(data_get($parameters, 'holding')),
            'innerCity' => YesNo::tryFrom(data_get($parameters, 'innerCity')),
            'investmentPropertyLetter' => YesNo::tryFrom(data_get($parameters, 'investmentPropertyLetter')),
            'legalRepresentation' => YesNo::tryFrom(data_get($parameters, 'legalRepresentation')),
            'multipleDwellings' => YesNo::tryFrom(data_get($parameters, 'multipleDwellings')),
            'occupancy' => Occupancy::tryFrom(data_get($parameters, 'occupancy')),
            'onMarketTransaction' => YesNo::tryFrom(data_get($parameters, 'onMarketTransaction')),
            'primaryPurpose' => PrimaryPurposeRealEstateAsset::tryFrom(data_get($parameters, 'primaryPurpose')),
            'primarySecurity' => YesNo::tryFrom(data_get($parameters, 'primarySecurity')),
            'primaryUsage' => PrimaryUsage::tryFrom(data_get($parameters, 'primaryUsage')),
            'purchaseUnderAOCWrap' => YesNo::tryFrom(data_get($parameters, 'purchaseUnderAOCWrap')),
            'remoteness' => Remoteness::tryFrom(data_get($parameters, 'remoteness')),
            'status' => RealEstateAssetStatus::tryFrom(data_get($parameters, 'status')),
            'toBeSold' => YesNo::tryFrom(data_get($parameters, 'toBeSold')),
            'toBeUsedAsSecurity' => YesNo::tryFrom(data_get($parameters, 'toBeUsedAsSecurity')),
            'transaction' => AssetTransaction::tryFrom(data_get($parameters, 'transaction')),
            'valuationProgram' => ValuationProgram::tryFrom(data_get($parameters, 'valuationProgram')),
            'valuationRequired' => YesNo::tryFrom(data_get($parameters, 'valuationRequired')),
            'verified' => YesNo::tryFrom(data_get($parameters, 'verified')),
        ]));
    }
}
