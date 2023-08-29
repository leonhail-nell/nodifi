<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application as Models;
use App\Nodifi\ModelStore;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class MotorVehicleType extends FinancedGoodType
{
    public ?string $body;

    public ?string $colour;

    public ?Enum\Cylinders $cylinders;

    public ?Enum\Doors $doors;

    public ?string $engineCapacity;

    public ?string $engineNumber;

    public ?Enum\FuelType $fuelType;

    public ?int $kilometres;

    public ?string $options;

    public ?string $registration;

    public ?CarbonInterface $registrationExpiryDate;

    public ?string $retail;

    public ?string $RRP;

    public ?string $series;

    public ?Enum\MotorVehicleCarExistLoan\SubFinancedGoodType $subFinancedGoodType;

    public ?Enum\Transmission $transmission;

    public ?string $variant;

    public static function fromPurchase(Models\Purchase $purchase): static
    {
        return new self([
            'kind_id' => $purchase->kind_id,
            'UniqueID' => ModelStore::remember($purchase),
            'assetDesc' => $purchase->description,
            'supplierType' => Enum\SupplierType::fromNodifi($purchase->application->loan->sale_type),
            'make' => $purchase->make,
            'model' => $purchase->model,
            'condition' => Enum\Condition::fromNodifi($purchase->condition),
            'value' => $value = Money::make($purchase->purchase_price),
            'GST' => $gst = $value->dividedBy(11),
            'quantity' => 1, // always one, seeing as we have multiple purchase resources
            'deposit' => Money::make($purchase->cash_deposit),
            'tradeIn' => Money::make($purchase->trade_in_amount),
            'serialNumber' => $purchase->serial_number,
            'engineNumber' => $purchase->engine_number,
            'registration' => $purchase->registration_number,
            'ownership' => OwnershipType::fromPurchase($purchase),
            'supplierName' => $purchase->vendor_name,
            'year' => $purchase->year_of_manufacture,
            'priceIncludeGst' => $value,
            'priceExcludeGst' => $value->minus($gst),
            'GSTInclusive' => YesNo::Yes,
            'colour' => $purchase->colour,
            'kilometres' => $purchase->odometer,
            'NVIC' => $purchase->nvic,
        ]);
    }

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(parent::toArray()), fn ($value) => filled($value));
    }
}
