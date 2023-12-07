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
use Illuminate\Support\Str;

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

    public static function fromPurchase(Purchase $purchase): static
    {
        $type = AssetType::fromNodifi($purchase->kind_id);
        $category = AssetCategory::fromNodifi($purchase->kind_id);

        return new self([
            'assetCost' => $purchase->purchase_price,
            'balloonAmount' => $purchase->application->loan->lender_submission_fields->balloon,
            'bikeType' => BikeType::tryFrom($purchase->kind_id),
            'category' => $category,
            'class' => AssetClass::from($purchase->condition),
            'colour' => (string) Str::of($purchase->colour)->lower()->ucfirst(),
            'complianceDate' => $purchase->compliance_date,
            'deposit' => $purchase->cash_deposit,
            'description' => $purchase->description,
            'engineNumber' => $purchase->engine_number,
            'make' => $purchase->make,
            'model' => $purchase->model,
            'nvic' => $purchase->nvic,
            'odometer' => $purchase->odometer ?: 0,
            'registrationNumber' => $purchase->registration_number,
            'registrationState' => State::fromNodifi($purchase->registration_state),
            'tradeIn' => TradeIn::fromPurchase($purchase),
            'variant' => $purchase->variant,
            'type' => $type,
            'vin' => $purchase->vin,
            'yearOfManufacture' => $purchase->year_of_manufacture,
        ]);
    }
}
