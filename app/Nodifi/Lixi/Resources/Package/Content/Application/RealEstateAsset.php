<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Models\Application\Asset;
use App\Nodifi\Contracts\AsSecurity;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\IncomeSituation;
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
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Concerns\HasOwners;
use App\Nodifi\Lixi\Resources\Contracts\IdentifiesOwnership;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Commercial;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\ConstructionDetails;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\ContractDetails;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\EstimatedValue;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\HeritageListing;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Industrial;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\PropertyType;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\RentalIncome;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Representation;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Residential;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\RestrictionOnUseOfLand;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Rural;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\VisitContact;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Zoning;
use App\Nodifi\Lixi\Resources\Types\PercentOwned;
use App\Nodifi\Lixi\Resources\Types\PercentOwned\Owner;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;

class RealEstateAsset extends LixiDataTransferObject implements AsSecurity, IdentifiesOwnership
{
    use HasOwners {
        ownership as baseOwnership;
    }
    use Sequenced;
    use UniquelyIdentified;

    public ?YesNo $approvalInPrinciple;

    public ?string $brokerReferenceNumber;

    public ?Commercial $commercial;

    public ?YesNo $construction;

    public ?ConstructionDetails $constructionDetails;

    public ?ContractDetails $contractDetails;

    public ?YesNo $contractOfSale;

    public ?DataSource $dataSource;

    public ?YesNo $encumbered;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Encumbrance[]|null */
    public ?array $encumbrance;

    public ?EstimatedValue $estimatedValue;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\EstimatedValues[]|null */
    public ?array $estimatedValues;

    /** @var \App\Nodifi\Lixi\Resources\Types\FundsDisbursement[]|null */
    public ?array $fundsDisbursement;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\FutureRentalIncome[]|null */
    public ?array $futureRentalIncome;

    public ?HeritageListing $heritageListing;

    public ?Holding $holding;

    public ?Industrial $industrial;

    public ?YesNo $innerCity;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Insurance[]|null */
    public ?array $insurance;

    public ?YesNo $investmentPropertyLetter;

    public ?YesNo $legalRepresentation;

    public ?YesNo $multipleDwellings;

    public ?NrasConsortium $NRASConsortium;

    public ?YesNo $NRASProperty;

    public ?Occupancy $occupancy;

    public ?YesNo $onMarketTransaction;

    public ?PercentOwned $percentOwned;

    public ?int $populationSize;

    public ?string $primaryLandUse;

    public ?PrimaryPurposeRealEstateAsset $primaryPurpose;

    public ?YesNo $primarySecurity;

    public ?PrimaryUsage $primaryUsage;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\PropertyExpense[]|null */
    public ?array $propertyExpense;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\PropertyFeatures[]|null */
    public ?array $propertyFeatures;

    public ?string $propertyID;

    public ?PropertyType $propertyType;

    public ?YesNo $purchaseUnderAOCWrap;

    public ?Remoteness $remoteness;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\RentalIncome[]|null */
    public ?array $rentalIncome;

    public ?Representation $representation;

    public ?Residential $residential;

    public ?RestrictionOnUseOfLand $restrictionOnUseOfLand;

    public ?Rural $rural;

    public ?string $siteDescription;

    public ?RealEstateAssetStatus $status;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Title[]|null */
    public ?array $title;

    public ?YesNo $toBeSold;

    public ?YesNo $toBeUsedAsSecurity;

    public ?AssetTransaction $transaction;

    public ?ValuationProgram $valuationProgram;

    public ?YesNo $valuationRequired;

    public ?YesNo $verified;

    public ?VisitContact $visitContact;

    public ?Zoning $zoning;

    public ?string $x_Address;

    public ?string $x_PropertyAgent;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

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

    public function monthlyIncome(): float
    {
        if (! $this->rentalIncome) {
            return 0.00;
        }

        return collect($this->rentalIncome)->bcsum(fn (RentalIncome $rentalIncome) => $rentalIncome->toMonthly());
    }

    public function toNodifi(): array
    {
        return [
            'address_id' => $this->x_Address,
            'kind_id' => $this->primaryPurpose?->assetKind(),
            'asset_description' => $this->occupancy?->toNodifi(),
            'asset_value' => $this->estimatedValue?->value,
            'description_other' => $this->transaction?->toNodifi(),
        ];
    }

    public function income(): array
    {
        return [
            'person_id' => $this->ownership()->keys()->first(),
            'incomeable_type' => Asset::make()->getMorphClass(),
            'incomeable_id' => $this->uniqueID,
            'kind_id' => Kinds\Income::rentalIncome()->value,
            'address_id' => $this->x_Address,
            'employment_job_status' => EmploymentJobStatus::otherIncome()->value,
            'income_period' => Frequency::monthly()->value,
            'income_situation' => IncomeSituation::secondary()->value,
            'investment_income' => floor($this->monthlyIncome()),
            'net_monthly_amount' => floor($this->monthlyIncome()),
            'start_date' => Date::now()->subDays(180)->toDateString(),
        ];
    }

    public function isConstruction(): bool
    {
        return $this->construction?->isYes() || ! is_null($this->constructionDetails);
    }

    public function ownership(?iterable $owners = null): Collection
    {
        return $this->baseOwnership(
            collect($this->percentOwned->owner ?? [])
                ->filter(fn (Owner $owner) => $owner->percent > 0)
        );
    }

    public function toSecurity(): array
    {
        return [
            'kind_id' => ($this->isConstruction() ? Kinds\Purchase::realEstateConstruction() : Kinds\Purchase::realEstateEstablished())->value,
            'purchase_price' => ($this->isConstruction() ? $this->constructionDetails?->totalAmount : $this->estimatedValue?->value) ?: 0,
            'description' => collect([
                $this->primaryPurpose?->value,
                $this->occupancy?->value,
                $this->transaction?->value,
            ])->filter()->implode(' - ') ?: null,
            'build_date' => $this->constructionDetails?->estimatedCompletionDate,
        ];
    }

    public function references(): array
    {
        return [
            'x_Address',
            'x_PropertyAgent',
        ];
    }
}
