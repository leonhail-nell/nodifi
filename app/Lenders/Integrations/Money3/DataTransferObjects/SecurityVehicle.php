<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects;

use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;

final class SecurityVehicle extends DataTransferObject
{
    public ?string $bodyType;

    public ?string $chasisNumber;

    public string $color;

    public ?string $colorInternal;

    public ?int $currentKms;

    public Money $depositTradeAmount;

    public ?float $engineCylinders;

    public ?string $engineNumber;

    public ?float $engineSize;

    public ?string $fuelType;

    public ?Money $glassValue;

    public ?bool $isNewVehicle;

    public string $make;

    public ?string $manufacturerNumber;

    public string $model;

    public ?string $note;

    public ?CarbonInterface $ppsrExpiryDate;

    public ?string $ppsrNumber;

    public ?string $ppsrRegnumber;

    public Money $purchaseAmount;

    public ?float $quoteValue;

    public ?string $registrationNumber;

    public ?CarbonInterface $regoRenewal;

    public ?string $transmission;

    public string $typeOfSecurity;

    public ?string $vinNumber;

    public ?float $weightGross;

    public int $year;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'depositTradeAmount' => Money::make($parameters['depositTradeAmount']),
            'glassValue' => Money::make($parameters['glassValue'] ?? null),
            'ppsrExpiryDate' => Date::parse($parameters['ppsrExpiryDate'] ?? null),
            'purchaseAmount' => Money::make($parameters['purchaseAmount']),
            'regoRenewal' => Date::parse($parameters['regoRenewal'] ?? null),
        ]));
    }

    public static function fromModel(Purchase $purchase): self
    {
        return new self([
            'typeOfSecurity' => PurchaseKind::from($purchase->kind_id)->label,
            'make' => $purchase->make,
            'model' => $purchase->model,
            'year' => $purchase->year_of_manufacture,
            'color' => $purchase->colour ?: 'Unknown',
            'purchaseAmount' => $purchase->purchase_price,
            'depositTradeAmount' => ($purchase->deposit + $purchase->trade_in_value),
            'registrationNumber' => $purchase->registration_number,
            'transmission' => $purchase->transmission,
            'currentKms' => $purchase->odometer,
            'vinNumber' => $purchase->vin,
            'engineNumber' => $purchase->engine_number,
            'isNewVehicle' => $purchase->isNew(),
            'bodyType' => $purchase->body_type,
            'fuelType' => $purchase->fuel_type,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'currentKms',
            'depositTradeAmount',
            'engineCylinders',
            'engineSize',
            'glassValue',
            'isNewVehicle',
            'ppsrExpiryDate',
            'purchaseAmount',
            'quoteValue',
            'regoRenewal',
            'weightGross',
            'year',
        ]), [
            'depositTradeAmount' => $this->depositTradeAmount->toFloat(),
            'glassValue' => $this->glassValue->toFloat(),
            'ppsrExpiryDate' => $this->ppsrExpiryDate->format('Y-m-d'),
            'purchaseAmount' => $this->purchaseAmount->toFloat(),
            'regoRenewal' => $this->regoRenewal->format('Y-m-d'),
        ]);
    }
}
