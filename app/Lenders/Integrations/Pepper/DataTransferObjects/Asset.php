<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Assets\TradeIn;
use App\Lenders\Integrations\Pepper\Enum\AssetClass;
use App\Lenders\Integrations\Pepper\Enum\BikeType;
use App\Lenders\Integrations\Pepper\Enum\Consumer\AssetCategory;
use App\Lenders\Integrations\Pepper\Enum\State;
use App\Nodifi\Money\Money;
use Carbon\Carbon;
use Carbon\CarbonInterface;

abstract class Asset extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Assets\AdditionalAssetDetail[]|null */
    public ?array $additionalAssetDetails;

    public Money $assetCost;

    public Money $balloonAmount;

    public ?BikeType $bikeType;

    public ?string $campaign;

    public ?AssetClass $class;

    public ?string $colour;

    public ?CarbonInterface $complianceDate;

    public Money $deposit;

    public ?string $description;

    public ?string $engineNumber;

    public ?string $hin;

    public ?int $hours;

    public ?string $invoiceNumber;

    public ?string $make;

    public ?string $model;

    public ?string $nvic;

    public ?int $odometer;

    public ?string $rbKey;

    public ?string $registrationNumber;

    public ?State $registrationState;

    public ?string $serialNumber;

    public ?TradeIn $tradeIn;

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
        ]));
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'additionalAssetDetails',
            'assetCost',
            'balloonAmount',
            'complianceDate',
            'deposit',
            'hours',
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
