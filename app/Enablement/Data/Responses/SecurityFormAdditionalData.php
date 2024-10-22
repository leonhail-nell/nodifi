<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use App\Enums\AuState;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Values\State;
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
        public string $bodyType,
        public string $transmission,
        public string $odometer,
        public string $hours,
        public string $fuelType,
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
            bodyType: $purchase->body_type ?: '',
            transmission: $purchase->transmission ?: '',
            odometer: (string) $purchase->odometer ?: '',
            hours: (string) $purchase->hours ?: '',
            fuelType: $purchase->fuel_type ?: '',
        );
    }
}
