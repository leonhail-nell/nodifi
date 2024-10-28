<?php

declare(strict_types=1);

namespace App\Enablement\Data;

use App\Enablement\Http\Requests\SaveSecurityRequest;
use App\Enums\AuState;
use App\Enums\Purchases\VendorType;
use App\Nodifi\Enum\BodyType;
use App\Nodifi\Enum\FuelType;
use App\Nodifi\Enum\Transmission;
use App\Nodifi\Enum\Values\State;
use App\Nodifi\Money\Money;
use DateTimeInterface;
use Illuminate\Support\Facades\Date;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class SaveSecurityData extends Data
{
    public function __construct(
        public ?string $kind_id,
        public bool $vendor_known,
        public ?string $vendor_name,
        public ?string $vendor_type,
        public ?string $vendor_business,
        public string $vendor_contact_name,
        public ?string $vendor_phone,
        public ?string $vendor_email,
        public ?string $condition,
        public ?string $nvic,
        public ?string $year_of_manufacture,
        public ?string $make,
        public ?string $model,
        public ?string $variant,
        public ?float $purchase_price,
        public ?float $cash_deposit,
        public ?float $trade_in_amount,
        public ?string $trade_in_description,
        public ?float $payout_amount,
        public ?string $payout_to,
        public ?string $vin,
        public ?string $serial_number,
        public ?string $hin,
        public ?string $engine_number,
        public ?string $registration_number,
        public ?State $registration_state,
        public ?DateTimeInterface $build_date,
        public ?DateTimeInterface $compliance_date,
        public ?string $colour,
        public ?BodyType $body_type,
        public ?Transmission $transmission,
        public ?string $odometer,
        public ?string $hours,
        public ?FuelType $fuel_type,
    ) {}

    public static function fromSaveSecurityRequest(SaveSecurityRequest $request): self
    {
        return new self(
            kind_id: $request->kindId,
            vendor_known: $request->boolean('vendorDetails.isVendorFound'),
            vendor_name: $request->input('vendorDetails.name'),
            vendor_type: VendorType::tryFromNull($request->input('vendorDetails.type'))?->value,
            vendor_business: $request->input('vendorDetails.business'),
            vendor_contact_name: $request->input('vendorDetails.contactName') ?: '',
            vendor_phone: $request->input('vendorDetails.phone'),
            vendor_email: $request->input('vendorDetails.email'),
            condition: $request->input('securityDetails.condition'),
            nvic: $request->input('additionalDetails.nvic'),
            year_of_manufacture: $request->input('securityDetails.yearOfManufacture'),
            make: $request->input('securityDetails.make'),
            model: $request->input('securityDetails.model'),
            variant: $request->input('securityDetails.variant'),
            purchase_price: Money::makeWhen($request->input('priceDetails.purchasePrice'))?->toFloat(),
            cash_deposit: Money::makeWhen($request->input('priceDetails.cashDeposit'))?->toFloat(),
            trade_in_amount: Money::makeWhen($request->input('priceDetails.tradeInAmount'))?->toFloat(),
            trade_in_description: $request->input('priceDetails.tradeInDescription'),
            payout_amount: Money::makeWhen($request->input('priceDetails.payoutAmount'))?->toFloat(),
            payout_to: $request->input('priceDetails.payoutTo'),
            vin: $request->input('additionalDetails.vin'),
            serial_number: $request->input('additionalDetails.serialNumber'),
            hin: $request->input('additionalDetails.hin'),
            engine_number: $request->input('additionalDetails.engineNumber'),
            registration_number: $request->input('additionalDetails.registrationNumber'),
            registration_state: AuState::tryFromNull($request->input('additionalDetails.registrationState'))?->toState() ?: State::tryFrom($request->input('additionalDetails.registrationState')),
            build_date: $request->date('additionalDetails.buildDate') ? Date::parse($request->date('additionalDetails.buildDate')) : null,
            compliance_date: $request->date('additionalDetails.complianceDate') ? Date::parse($request->date('additionalDetails.complianceDate')) : null,
            colour: $request->input('additionalDetails.colour'),
            body_type: BodyType::tryFromNull($request->input('additionalDetails.bodyType')),
            transmission: Transmission::tryFromNull($request->input('additionalDetails.transmission')),
            odometer: $request->input('additionalDetails.odometer'),
            hours: $request->input('additionalDetails.hours'),
            fuel_type: FuelType::tryFromNull($request->input('additionalDetails.fuelType')),
        );
    }
}
