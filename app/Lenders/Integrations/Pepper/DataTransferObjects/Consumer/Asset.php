<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Assets\TradeIn;
use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\AssetCategory;
use App\Lenders\Integrations\Pepper\Enum\AssetClass;
use App\Lenders\Integrations\Pepper\Enum\AssetType;
use App\Lenders\Integrations\Pepper\Enum\BikeType;
use App\Lenders\Integrations\Pepper\Enum\Consumer\AdditionalAsset;
use App\Lenders\Integrations\Pepper\Enum\State;
use App\Models\Application\Purchase;
use App\Nodifi\Money\Money;
use Carbon\Carbon;
use Carbon\CarbonInterface;

final class Asset extends DataTransferObject
{
    public ?AdditionalAsset $additionalAsset;

    /** @var \App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Assets\AdditionalAssetDetail[]|null */
    public ?array $additionalAssetDetails;

    public Money $assetCost;

    public Money $balloonAmount;

    public ?BikeType $bikeType;

    public ?string $campaign;

    public AssetCategory $category;

    public ?AssetClass $class;

    public ?string $colour;

    public ?CarbonInterface $complianceDate;

    public Money $deposit;

    public ?string $engineNumber;

    public ?string $hin;

    public ?string $invoiceNumber;

    public ?string $make;

    public ?string $model;

    public ?string $nvic;

    public ?int $odometer;

    public ?string $rbKey;

    public ?string $registrationNumber;

    public ?State $registrationState;

    public ?TradeIn $tradeIn;

    public AssetType $type;

    public ?string $variant;

    public ?string $vin;

    public ?int $yearOfManufacture;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'assetCost' => Money::make($parameters['assetCost']),
            'balloonAmount' => Money::make($parameters['balloonAmount']),
            'bikeType' => BikeType::tryFrom($parameters['bikeType']),
            'category' => AssetCategory::from($parameters['category']),
            'complianceDate' => Carbon::parse($parameters['complianceDate']),
            'deposit' => Money::make($parameters['deposit'] ?? null),
            'registrationState' => State::tryFrom($parameters['registrationState']),
            'type' => AssetType::from($parameters['type']),
        ]));
    }

    public static function fromModel(Purchase $purchase): self
    {
        $type = AssetType::fromNodifi($purchase->kind_id);
        $category = AssetCategory::fromNodifi($purchase->kind_id);

        return new self([
            'assetCost' => $purchase->purchase_price,
            'balloonAmount' => $purchase->application->loan->requested_balloon,
            'bikeType' => BikeType::tryFrom($purchase->kind_id),
            'category' => $category,
            'class' => AssetClass::from($purchase->condition),
            'colour' => $purchase->colour,
            'complianceDate' => $purchase->compliance_date,
            'deposit' => $purchase->cash_deposit,
            'engineNumber' => $purchase->engine_number,
            'nvic' => $purchase->nvic,
            'odometer' => $purchase->odometer ?: 0,
            'registrationNumber' => $purchase->registration_number,
            'registrationState' => State::tryFrom($purchase->registration_state),
            'tradeIn' => TradeIn::fromModel($purchase),
            'type' => $type,
            'vin' => $purchase->vin,
            'yearOfManufacture' => $purchase->year_of_manufacture,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'additionalAssetDetails',
            'assetCost',
            'balloonAmount',
            'complianceDate',
            'deposit',
            'odometer',
            'yearOfManufacture',
        ]), [
            'assetCost' => $this->assetCost->toInteger(),
            'balloonAmount' => $this->balloonAmount->toFloat(),
            'complianceDate' => $this->complianceDate->format('Y-m-d'),
            'deposit' => $this->deposit->toInteger(),
        ]);
    }
}
