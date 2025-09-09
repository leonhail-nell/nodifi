<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Contracts\AsSecurity;
use App\Nodifi\Enum\Kinds\Asset;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\AssetTransaction;
use App\Nodifi\Lixi\Enum\FinancialInstitution;
use App\Nodifi\Lixi\Enum\FinancialTransactionType;
use App\Nodifi\Lixi\Enum\NonRealEstateAssetType;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Concerns\HasOwners;
use App\Nodifi\Lixi\Resources\Contracts\AssetDescriptor;
use App\Nodifi\Lixi\Resources\Contracts\IdentifiesOwnership;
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
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\PlantEquipmentAndIndustrial;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\PPSR;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\ToolsOfTrade;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\Watercraft;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\WaterRights;
use App\Nodifi\Lixi\Resources\Types\PercentOwned;
use App\Nodifi\Lixi\Resources\Types\PercentOwned\Owner;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class NonRealEstateAsset extends LixiDataTransferObject implements AsSecurity, IdentifiesOwnership
{
    use HasOwners {
        ownership as baseOwnership;
    }
    use Sequenced;
    use UniquelyIdentified;

    public ?AgriculturalAsset $agriculturalAsset;

    public ?Aircraft $aircraft;

    /** @var float|int|null */
    public $amountToBeReduced;

    public ?string $assetReferenceNumber;

    public ?Business $business;

    public ?CleaningEquipment $cleaningEquipment;

    public ?ContractDetails $contractDetails;

    public ?YesNo $contractOfSale;

    public ?EarthMovingMiningAndConstruction $earthMovingMiningAndConstruction;

    public ?YesNo $encumbered;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\Encumbrance[]|null */
    public ?array $encumbrance;

    public ?EstimatedValue $estimatedValue;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\EstimatedValues[]|null */
    public ?array $estimatedValues;

    public ?FinancialAsset $financialAsset;

    public ?FinancialTransactionType $financialTransactionType;

    /** @var \App\Nodifi\Lixi\Resources\Types\FundsDisbursement[]|null */
    public ?array $fundsDisbursement;

    public ?HospitalityAndLeisure $hospitalityAndLeisure;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\Insurance[]|null */
    public ?array $insurance;

    public ?ITAndAVEquipment $ITAndAVEquipment;

    public ?string $lenderAssessmentReason;

    public ?YesNo $lenderAssessmentRequired;

    public ?Licence $licence;

    public ?MaterialsHandlingAndLifting $materialsHandlingAndLifting;

    public ?MedicalEquipment $medicalEquipment;

    public ?MobileComputing $mobileComputing;

    public ?MotorVehicle $motorVehicle;

    public ?OfficeEquipment $officeEquipment;

    public ?OtherAsset $otherAsset;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\OwnershipDocument[]|null */
    public ?array $ownershipDocument;

    public ?PercentOwned $percentOwned;

    public ?PlantEquipmentAndIndustrial $plantEquipmentAndIndustrial;

    public ?PPSR $PPSR;

    public ?YesNo $primarySecurity;

    public ?YesNo $toBeReduced;

    public ?YesNo $toBeSold;

    public ?YesNo $toBeUsedAsSecurity;

    public ?ToolsOfTrade $toolsOfTrade;

    public ?AssetTransaction $transaction;

    public ?NonRealEstateAssetType $type;

    public ?YesNo $verified;

    public ?Watercraft $watercraft;

    public ?WaterRights $waterRights;

    public ?string $x_CustomerTransactionAnalysis;

    public ?string $x_VendorTaxInvoice;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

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

    public function toNodifi(): array
    {
        return collect([
            'kind_id' => $this->resolveKind(),
            'asset_description' => data_get($this->asset(), 'description'),
            'asset_value' => $this->estimatedValue(),
            'description_other' => $this->asset()?->description(),
            'ownership' => $this->ownership()->toArray(),
        ])->when($this->financialAsset->accountNumber ?? false, function (Collection $data) {
            return $data->merge($this->financialAsset->accountNumber->toNodifi());
        })->when($this->motorVehicle, function (Collection $data) {
            return $data->merge($this->motorVehicle->toNodifi());
        })->when($this->financialAsset, function (Collection $data) {
            return $data->merge($this->financialAsset->toNodifi());
        })->when($this->toolsOfTrade, function (Collection $data) {
            return $data->merge($this->toolsOfTrade->toNodifi());
        })->when($this->otherAsset, function (Collection $data) {
            return $data->merge($this->otherAsset->toNodifi());
        })->toArray();
    }

    public function toSecurity(): array
    {
        return array_merge($this->asset()?->toSecurity() ?: [], [
            'purchase_price' => $this->contractDetails?->totalCost,
            'cash_deposit' => $this->contractDetails?->depositAmount,
            'vendor_type' => $this->contractDetails?->supplierType?->toNodifi(),
            'trade_in_amount' => $this->contractDetails?->tradeInAmount,
            'payout_amount' => $this->contractDetails?->tradeInExistingFinance,
            'payout_to' => data_get(Arr::first($this->encumbrance ?: []), 'inFavourOf.0.name'),
        ]);
    }

    public function financialInstitution(): ?FinancialInstitution
    {
        if (! $this->type->isFinancialAsset()) {
            return null;
        }

        return $this->financialAsset->accountNumber->financialInstitution;
    }

    /**
     * A type is set for non-real estate assets and additional information about
     * that asset is then made available via a corresponding sibling elements.
     *
     * @see \App\Nodifi\Lixi\Enum\NonRealEstateAssetType::element()
     */
    public function asset(): ?AssetDescriptor
    {
        if (! $this->type) {
            return null;
        }

        return data_get($this, $this->type->element());
    }

    public function estimatedValue(): ?float
    {
        if (! $this->estimatedValue) {
            return null;
        }

        return $this->estimatedValue->value;
    }

    public function isMotorcycle(): bool
    {
        if (! ($asset = $this->asset())) {
            return false;
        }

        if (! method_exists($asset, 'isMotorcycle')) {
            return false;
        }

        return $asset->isMotorcycle();
    }

    public function ownership(?iterable $owners = null): Collection
    {
        return $this->baseOwnership(
            collect($this->percentOwned->owner ?? [])
                ->filter(fn (Owner $owner) => $owner->percent > 0)
        );
    }

    public function references(): array
    {
        return [
            'x_CustomerTransactionAnalysis',
            'x_VendorTaxInvoice',
        ];
    }

    public function resolveKind(): ?string
    {
        return $this->isMotorcycle()
            ? Asset::motorBike()->value
            : optional(data_get($this->asset(), 'type'))->assetKind();
    }
}
