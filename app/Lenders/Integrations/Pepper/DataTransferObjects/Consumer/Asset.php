<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Asset as BaseAsset;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Assets\TradeIn;
use App\Lenders\Integrations\Pepper\Enum\AssetClass;
use App\Lenders\Integrations\Pepper\Enum\BikeType;
use App\Lenders\Integrations\Pepper\Enum\Consumer\AdditionalAsset;
use App\Lenders\Integrations\Pepper\Enum\Consumer\AssetCategory;
use App\Lenders\Integrations\Pepper\Enum\Consumer\AssetType;
use App\Lenders\Integrations\Pepper\Enum\State;
use App\Models\Application\Purchase;

final class Asset extends BaseAsset
{
    public ?AdditionalAsset $additionalAsset;

    public AssetCategory $category;

    public AssetType $type;

    public ?State $registrationState;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'additionalAsset' => AdditionalAsset::tryFrom($parameters['additionalAsset'] ?? null),
            'category' => AssetCategory::from($parameters['category']),
            'type' => AssetType::from($parameters['type']),
            'registrationState' => State::tryFrom($parameters['registrationState'] ?? null),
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
            'description' => $purchase->description,
            'engineNumber' => $purchase->engine_number,
            'nvic' => $purchase->nvic,
            'odometer' => $purchase->odometer ?: 0,
            'registrationNumber' => $purchase->registration_number,
            'registrationState' => State::fromNodifi($purchase->registration_state),
            'tradeIn' => TradeIn::fromPurchase($purchase),
            'type' => $type,
            'vin' => $purchase->vin,
            'yearOfManufacture' => $purchase->year_of_manufacture,
            'make' => $purchase->make,
            'model' => $purchase->model,
            'variant' => $purchase->variant,
        ]);
    }
}
