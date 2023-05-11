<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Asset as BaseAsset;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Assets\TradeIn;
use App\Lenders\Integrations\Pepper\Enum\AssetClass;
use App\Lenders\Integrations\Pepper\Enum\BikeType;
use App\Lenders\Integrations\Pepper\Enum\Commercial\AdditionalAsset;
use App\Lenders\Integrations\Pepper\Enum\Commercial\AssetCategory;
use App\Lenders\Integrations\Pepper\Enum\Commercial\AssetType;
use App\Lenders\Integrations\Pepper\Enum\State;
use App\Models\Application\Purchase;

final class Asset extends BaseAsset
{
    public ?AdditionalAsset $additionalAsset;

    public AssetCategory $category;

    public AssetType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'additionalAsset' => AdditionalAsset::tryFrom($parameters['additionalAsset'] ?? null),
            'category' => AssetCategory::from($parameters['category']),
            'type' => AssetType::from($parameters['type']),
        ]));
    }

    public static function fromPurchase(Purchase $purchase): static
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
            'registrationState' => State::tryFrom($purchase->registration_state),
            'tradeIn' => TradeIn::fromModel($purchase),
            'type' => $type,
            'vin' => $purchase->vin,
            'yearOfManufacture' => $purchase->year_of_manufacture,
        ]);
    }
}
