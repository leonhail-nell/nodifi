<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\ApplicationForms\Data\Responses\AddressData;
use App\Data\Data;
use App\Enums\AuState;
use App\Enums\Purchases\ValuationMethod;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\BodyType;
use App\Nodifi\Enum\FuelType;
use App\Nodifi\Enum\Transmission;
use App\Nodifi\Enum\Values\State;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class SecurityFormAdditionalData extends Data
{
    public function __construct(
        public string $vin,
        public string $nvic,
        public string $serialNumber,
        public string $hin,
        public string $engineNumber,
        public string $registrationNumber,
        public ?State $registrationState,
        public ?CarbonInterface $buildDate,
        public ?CarbonInterface $complianceDate,
        public string $colour,
        public ?BodyType $bodyType,
        public ?Transmission $transmission,
        public string $odometer,
        public string $hours,
        public ?FuelType $fuelType,
        public string $valuerName,
        public ?ValuationMethod $valuationMethod,
        public ?CarbonInterface $valuationDate,
        public ?Money $valuationAmount,
        public ?AddressData $propertyAddress,
    ) {}

    public static function fromPurchase(Purchase $purchase): static
    {
        return new self(
            vin: $purchase->vin ?: '',
            nvic: $purchase->nvic ?: '',
            serialNumber: $purchase->serial_number ?: '',
            hin: $purchase->hin ?: '',
            engineNumber: $purchase->engine_number ?: '',
            registrationNumber: $purchase->registration_number ?: '',
            registrationState: AuState::tryFromNull($purchase->registration_state)?->toState() ?: State::tryFrom($purchase->registration_state),
            buildDate: $purchase->build_date,
            complianceDate: $purchase->compliance_date,
            colour: $purchase->colour ?: '',
            bodyType: BodyType::tryFromNull($purchase->body_type),
            transmission: Transmission::tryFromNull($purchase->transmission),
            odometer: (string) $purchase->odometer ?: '',
            hours: (string) $purchase->hours ?: '',
            fuelType: FuelType::tryFromNull($purchase->fuel_type),
            valuerName: $purchase->valuer_name ?: '',
            valuationMethod: $purchase->valuation_method,
            valuationDate: $purchase->valuation_date,
            valuationAmount: Money::makeWhen($purchase->valuation_amount),
            propertyAddress: filled($purchase->propertyAddress)
                ? AddressData::fromAddress($purchase->propertyAddress)
                : null,
        );
    }
}
