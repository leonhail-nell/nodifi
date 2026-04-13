<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\Data\Data;
use App\Enablement\Http\Requests\SavePolicyRequest;
use App\Enablement\Http\Requests\SaveSecurityRequest;
use App\Enums\AuState;
use App\Enums\Purchases\ValuationMethod;
use App\Enums\Purchases\VendorType;
use App\Nodifi\Enum\BodyType;
use App\Nodifi\Enum\FuelType;
use App\Nodifi\Enum\Kinds\Purchase;
use App\Nodifi\Enum\Transmission;
use App\Nodifi\Enum\Values\State;
use App\Nodifi\Money\Money;
use DateTimeInterface;
use Illuminate\Support\Facades\Date;
use Spatie\LaravelData\Optional;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class UpdateSecurityData extends Data
{
    public function __construct(
        public Optional|string $kind_id,
        public Optional|bool $vendor_known,
        public Optional|string|null $vendor_name,
        public Optional|string|null $vendor_type,
        public Optional|string|null $vendor_business,
        public Optional|string|null $vendor_phone,
        public Optional|string|null $vendor_email,
        public Optional|string|null $condition,
        public Optional|string|null $nvic,
        public Optional|string|null $year_of_manufacture,
        public Optional|string|null $make,
        public Optional|string|null $model,
        public Optional|string|null $variant,
        public Optional|float|null $purchase_price,
        public Optional|float|null $cash_deposit,
        public Optional|float|null $trade_in_amount,
        public Optional|string|null $trade_in_description,
        public Optional|float|null $payout_amount,
        public Optional|string|null $payout_to,
        public Optional|string|null $vin,
        public Optional|string|null $serial_number,
        public Optional|string|null $hin,
        public Optional|string|null $engine_number,
        public Optional|string|null $registration_number,
        public Optional|State|null $registration_state,
        public Optional|DateTimeInterface|null $build_date,
        public Optional|DateTimeInterface|null $compliance_date,
        public Optional|string|null $colour,
        public Optional|BodyType|null $body_type,
        public Optional|Transmission|null $transmission,
        public Optional|string|null $odometer,
        public Optional|string|null $hours,
        public Optional|FuelType|null $fuel_type,
        public Optional|bool $is_financed,
        public Optional|float|null $stamp_duty,
        public Optional|float|null $gst_on_property,
        public Optional|string|null $valuer_name,
        public Optional|string|null $valuation_method,
        public Optional|DateTimeInterface|null $valuation_date,
        public Optional|float|null $valuation_amount,
        public Optional|string|null $description,
    ) {}

    public static function fromSaveSecurityRequest(SaveSecurityRequest $request): self
    {
        return self::defaultOptional([
            'kind_id' => $request->input('kindId') ?: Purchase::otherNotListed()->value,
            'vendor_known' => $request->boolean('vendorDetails.isVendorFound'),
            'vendor_name' => $request->input('vendorDetails.name'),
            'vendor_type' => VendorType::tryFromNull($request->input('vendorDetails.type'))?->value,
            'vendor_business' => $request->input('vendorDetails.business'),
            'vendor_phone' => $request->input('vendorDetails.phone'),
            'vendor_email' => $request->input('vendorDetails.email'),
            'condition' => $request->input('securityDetails.condition'),
            'nvic' => $request->input('additionalDetails.nvic'),
            'year_of_manufacture' => $request->input('securityDetails.yearOfManufacture'),
            'make' => $request->input('securityDetails.make'),
            'model' => $request->input('securityDetails.model'),
            'variant' => $request->input('securityDetails.variant'),
            'purchase_price' => Money::makeWhen($request->input('priceDetails.purchasePrice'))?->toFloat(),
            'cash_deposit' => Money::makeWhen($request->input('priceDetails.cashDeposit'))?->toFloat(),
            'trade_in_amount' => Money::makeWhen($request->input('priceDetails.tradeInAmount'))?->toFloat(),
            'trade_in_description' => $request->input('priceDetails.tradeInDescription'),
            'payout_amount' => Money::makeWhen($request->input('priceDetails.payoutAmount'))?->toFloat(),
            'payout_to' => $request->input('priceDetails.payoutTo'),
            'vin' => $request->input('additionalDetails.vin'),
            'serial_number' => $request->input('additionalDetails.serialNumber'),
            'hin' => $request->input('additionalDetails.hin'),
            'engine_number' => $request->input('additionalDetails.engineNumber'),
            'registration_number' => $request->input('additionalDetails.registrationNumber'),
            'registration_state' => AuState::tryFromNull($request->input('additionalDetails.registrationState'))?->toState() ?: State::tryFrom($request->input('additionalDetails.registrationState')),
            'build_date' => $request->date('additionalDetails.buildDate') ? Date::parse($request->date('additionalDetails.buildDate')) : null,
            'compliance_date' => $request->date('additionalDetails.complianceDate') ? Date::parse($request->date('additionalDetails.complianceDate')) : null,
            'colour' => $request->input('additionalDetails.colour'),
            'body_type' => BodyType::tryFromNull($request->input('additionalDetails.bodyType')),
            'transmission' => Transmission::tryFromNull($request->input('additionalDetails.transmission')),
            'odometer' => $request->input('additionalDetails.odometer'),
            'hours' => $request->input('additionalDetails.hours'),
            'fuel_type' => FuelType::tryFromNull($request->input('additionalDetails.fuelType')),
            'stamp_duty' => Money::makeWhen($request->input('priceDetails.stampDuty'))?->toFloat(),
            'gst_on_property' => Money::makeWhen($request->input('priceDetails.gst'))?->toFloat(),
            'valuer_name' => $request->input('valuation.valuerName'),
            'valuation_method' => ValuationMethod::tryFromNull($request->input('valuation.valuationMethod'))?->value,
            'valuation_date' => $request->date('valuation.valuationDate') ? Date::parse($request->date('valuation.valuationDate')) : null,
            'valuation_amount' => Money::makeWhen($request->input('valuation.valuationAmount'))?->toFloat(),
        ]);
    }

    public static function fromSavePolicyRequest(SavePolicyRequest $request): self
    {
        return self::defaultOptional([
            'kind_id' => $request->input('type'),
            'vendor_name' => $request->input('provider'),
            'purchase_price' => Money::makeWhen($request->input('premium'))?->toFloat(),
            'is_financed' => $request->boolean('isFinanced'),
            'description' => $request->input('description'),
        ]);
    }
}
