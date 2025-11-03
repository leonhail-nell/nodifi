<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer;

use App\Enablement\Support\LoanDetails;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Asset as BaseAsset;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Assets\AdditionalAssetDetail;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Assets\TradeIn;
use App\Lenders\Integrations\Pepper\Enum\AssetClass;
use App\Lenders\Integrations\Pepper\Enum\BikeType;
use App\Lenders\Integrations\Pepper\Enum\Colour;
use App\Lenders\Integrations\Pepper\Enum\Consumer\AdditionalAsset;
use App\Lenders\Integrations\Pepper\Enum\Consumer\AssetCategory;
use App\Lenders\Integrations\Pepper\Enum\Consumer\AssetType;
use App\Lenders\Integrations\Pepper\Enum\State;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds;
use Illuminate\Support\Str;
use RuntimeException;

final class Asset extends BaseAsset
{
    public AdditionalAsset $additionalAsset;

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
        /** @var \App\Lenders\Integrations\Pepper\Enum\Consumer\AssetType|null $type */
        $type = AssetType::fromNodifi($purchase->kind_id);

        $category = AssetCategory::fromNodifi($purchase->kind_id);

        $additionalAssets = match ($type) {
            AssetType::boat() => $purchase
                ->application
                ?->purchases
                ->filter->hasKind(Kinds\Purchase::lightTrailer(), Kinds\Purchase::marineEngine())
                ->values(),
            AssetType::personalWatercraft() => $purchase
                ->application
                ?->purchases
                ->filter->hasKind(Kinds\Purchase::lightTrailer())
                ->values(),
            default => null,
        } ?: collect();

        $additionalAsset = match (true) {
            $type?->isBoat()
                && $additionalAssets->count() === 2
                && $additionalAssets->contains->hasKind(Kinds\Purchase::marineEngine())
                && $additionalAssets->contains->hasKind(Kinds\Purchase::lightTrailer()) => AdditionalAsset::trailerAndOutboardEngine(),
            $type?->isBoat()
                && $additionalAssets->count() === 1
                && $additionalAssets->contains->hasKind(Kinds\Purchase::marineEngine()) => AdditionalAsset::outboardEngine(),
            ($type?->isBoat() || $type?->isPersonalWatercraft())
                && $additionalAssets->count() === 1
                && $additionalAssets->contains->hasKind(Kinds\Purchase::lightTrailer()) => AdditionalAsset::trailer(),
            default => AdditionalAsset::none(),
        };

        $details = LoanDetails::fromApplication($purchase->application ?: throw new RuntimeException());

        return new self([
            'additionalAssetDetails' => $additionalAssets
                ->map(AdditionalAssetDetail::fromModel(...))
                ->all(),
            'additionalAsset' => $additionalAsset,
            'assetCost' => $details->amountPurchased(),
            'balloonAmount' => $details->balloon()->amount->toFloat(),
            'bikeType' => BikeType::fromNodifi($purchase->kind_id),
            'category' => $category,
            'class' => AssetClass::fromPurchase($purchase),
            'colour' => Colour::tryFrom(Str::title($purchase->colour ?: ''))?->value ?: '',
            'complianceDate' => $purchase->compliance_date?->format('Y-m-d'),
            'deposit' => $details->cashDeposit(),
            'description' => $purchase->formatted_description,
            'engineNumber' => $purchase->engine_number ?: '',
            'nvic' => $type?->isMotorvehicle() ? $purchase->nvic : '',
            'odometer' => $purchase->odometer ?: 0,
            'registrationNumber' => $purchase->registration_number ?: '',
            'registrationState' => State::fromNodifi($purchase->registration_state),
            'tradeIn' => new TradeIn([
                'payoutAmount' => $details->payout(),
                'value' => $details->tradeIn(),
            ]),
            'type' => $type,
            'vin' => $purchase->vin ?: '',
            'hin' => $purchase->hin ?: '',
            'yearOfManufacture' => $purchase->year_of_manufacture,
            'make' => $purchase->make ?: '',
            'model' => $purchase->model ?: '',
            'variant' => $purchase->variant ?: '',
            'serialNumber' => $purchase->serial_number ?: '',
            'hours' => $purchase->hours ?: 0,
        ]);
    }
}
