<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use App\Data\KindData;
use App\Enums\AuState;
use App\Enums\Purchases\ValuationMethod;
use App\Enums\Purchases\VendorType;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\BodyType;
use App\Nodifi\Enum\FuelType;
use App\Nodifi\Enum\Transmission;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\State;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class SecurityIndexData extends Data
{
    public function __construct(
        public string $id,
        public ?KindData $kind,
        public ?string $parentKindId,
        public string $displayName,
        public ?Condition $condition,
        public ?Money $purchasePrice,
        public ?Money $loanAmount,
        public ?Money $cashDeposit,
        public ?Money $tradeInAmount,
        public string $tradeInDescription,
        public ?Money $payoutAmount,
        public string $payoutTo,
        public bool $vendorKnown,
        public ?VendorType $vendorType,
        public string $vendorBusiness,
        public string $vendorName,
        public string $vendorContactName,
        public string $vendorPhone,
        public string $vendorEmail,
        public string $vendorAddress,
        public string $hin,
        public ?int $hours,
        public string $engineNumber,
        public string $registrationNumber,
        public ?State $registrationState,
        public ?CarbonInterface $buildDate,
        public ?CarbonInterface $complianceDate,
        public string $colour,
        public ?BodyType $bodyType,
        public ?Transmission $transmission,
        public int $odometer,
        public ?FuelType $fuelType,
        public string $nvic,
        public ?int $yearOfManufacture,
        public string $vin,
        public string $make,
        public string $model,
        public string $variant,
        public string $serialNumber,
        public ?Money $stampDuty,
        public ?Money $gstOnProperty,
        public string $valuerName,
        public ?ValuationMethod $valuationMethod,
        public ?CarbonInterface $valuationDate,
        public ?Money $valuationAmount,
        public string $propertyAddress,
    ) {}

    public static function fromPurchase(Purchase $purchase): static
    {
        return new self(
            id: $purchase->id,
            kind: KindData::tryFrom($purchase->kind),
            parentKindId: $purchase->kind?->parent_kind_id ?: '',
            displayName: $purchase->formatted_description,
            condition: Condition::tryFrom($purchase->condition),
            purchasePrice: Money::makeWhen($purchase->purchase_price),
            loanAmount: Money::makeWhen($purchase->required_loan_amount),
            cashDeposit: Money::makeWhen($purchase->cash_deposit),
            tradeInAmount: Money::makeWhen($purchase->trade_in_amount),
            tradeInDescription: $purchase->trade_in_description ?: '',
            payoutAmount: Money::makeWhen($purchase->payout_amount),
            payoutTo: $purchase->payout_to ?: '',
            vendorKnown: $purchase->isVendorKnown(),
            vendorType: VendorType::tryFromNull($purchase->vendor_type),
            vendorBusiness: $purchase->vendor_business ?? '',
            vendorName: $purchase->vendor_name ?: '',
            vendorContactName: $purchase->vendor_contact_name ?: '',
            vendorPhone: $purchase->vendor_phone ?: '',
            vendorEmail: $purchase->vendor_email ?: '',
            vendorAddress: $purchase->address?->fullAddress() ?: '',
            hin: $purchase->hin ?: '',
            hours: $purchase->hours,
            engineNumber: $purchase->engine_number ?: '',
            registrationNumber: $purchase->registration_number ?: '',
            registrationState: AuState::tryFromNull($purchase->registration_state)?->toState() ?: State::tryFrom($purchase->registration_state),
            buildDate: $purchase->build_date,
            complianceDate: $purchase->compliance_date,
            colour: $purchase->colour ?: '',
            bodyType: BodyType::tryFrom($purchase->body_type ?: ''),
            transmission: Transmission::tryFrom($purchase->transmission ?: ''),
            odometer: $purchase->odometer ?: 0,
            fuelType: FuelType::tryFrom($purchase->fuel_type ?: ''),
            nvic: $purchase->nvic ?: '',
            yearOfManufacture: $purchase->year_of_manufacture,
            vin: $purchase->vin ?: '',
            make: $purchase->make ?: '',
            model: $purchase->model ?: '',
            variant: $purchase->variant ?: '',
            serialNumber: $purchase->serial_number ?: '',
            stampDuty: Money::makeWhen($purchase->stamp_duty),
            gstOnProperty: Money::makeWhen($purchase->gst_on_property),
            valuerName: $purchase->valuer_name ?: '',
            valuationMethod: $purchase->valuation_method,
            valuationDate: $purchase->valuation_date,
            valuationAmount: Money::makeWhen($purchase->valuation_amount),
            propertyAddress: $purchase->propertyAddress?->fullAddress() ?: '',
        );
    }
}
