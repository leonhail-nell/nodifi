<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use App\Models\Application\Purchase;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class SecurityIndexData extends Data
{
    public function __construct(
        public string $id,
        public string $kind,
        public string $displayName,
        public ?Money $purchasePrice,
        public ?Money $loanAmount,
        public ?Money $cashDeposit,
        public ?Money $tradeInAmount,
        public string $tradeInDescription,
        public ?Money $payoutAmount,
        public string $payoutTo,
        public string $vendorName,
        public string $vendorContactName,
        public string $vendorPhone,
        public string $vendorEmail,
        public string $vendorAddress,
        public string $hin,
        public string $engineNumber,
        public string $registrationNumber,
        public string $registrationState,
        public ?CarbonInterface $buildDate,
        public ?CarbonInterface $complianceDate,
        public string $colour,
        public string $bodyType,
        public string $transmission,
        public int $odometer,
        public string $fuelType,
        public string $nvic,
    ) {}

    public static function fromPurchase(Purchase $purchase): static
    {
        return new self(
            id: $purchase->id,
            kind: $purchase->kind_id,
            displayName: $purchase->formatted_description,
            purchasePrice: Money::makeWhen($purchase->purchase_price),
            loanAmount: Money::makeWhen($purchase->required_loan_amount),
            cashDeposit: Money::makeWhen($purchase->cash_deposit),
            tradeInAmount: Money::makeWhen($purchase->trade_in_amount),
            tradeInDescription: $purchase->trade_in_description ?: '',
            payoutAmount: Money::makeWhen($purchase->payout_amount),
            payoutTo: $purchase->payout_to ?: '',
            vendorName: $purchase->vendor_name ?: '',
            vendorContactName: $purchase->vendor_contact_name ?: '',
            vendorPhone: $purchase->vendor_phone ?: '',
            vendorEmail: $purchase->vendor_email ?: '',
            vendorAddress: $purchase->address?->fullAddress() ?: '',
            hin: $purchase->hin ?: '',
            engineNumber: $purchase->engine_number ?: '',
            registrationNumber: $purchase->registration_number ?: '',
            registrationState: $purchase->registration_state ?: '',
            buildDate: $purchase->build_date,
            complianceDate: $purchase->compliance_date,
            colour: $purchase->colour ?: '',
            bodyType: $purchase->body_type ?: '',
            transmission: $purchase->transmission ?: '',
            odometer: $purchase->odometer ?: 0,
            fuelType: $purchase->fuel_type ?: '',
            nvic: $purchase->nvic ?: '',
        );
    }
}
