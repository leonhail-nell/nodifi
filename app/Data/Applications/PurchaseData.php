<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\KindData;
use App\Data\MoneyData;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Values\Condition;
use DateTimeImmutable;
use Spatie\LaravelData\Data;

class PurchaseData extends Data
{
    public function __construct(
        public int $id,
        public ?KindData $kind,
        public ?Condition $condition,
        public string $vendorKnown,
        public string $vendorName,
        public string $vendorPhone,
        public string $nvic,
        public ?int $yearOfManufacture,
        public string $make,
        public string $model,
        public string $variant,
        public ?MoneyData $purchasePrice,
        public ?MoneyData $cashDeposit,
        public ?MoneyData $tradeInAmount,
        public string $tradeInDescription,
        public ?MoneyData $payoutAmount,
        public string $payoutTo,
        public ?MoneyData $requiredLoanAmount,
        public string $vin,
        public string $engineNumber,
        public string $registrationNumber,
        public string $registrationState,
        public ?DateTimeImmutable $buildDate,
        public ?DateTimeImmutable $complianceDate,
        public string $colour,
        public ?int $odometer,
        public string $hin,
        public ?int $hours,
        public string $serialNumber
    ) {
    }

    public static function fromPurchase(Purchase $purchase): PurchaseData
    {
        return new self(
            $purchase->id,
            KindData::tryFrom($purchase->kind),
            Condition::tryFrom($purchase->condition),
            $purchase->vendor_known ?: '',
            $purchase->vendor_name ?: '',
            $purchase->vendor_phone ?: '',
            $purchase->nvic ?: '',
            $purchase->year_of_manufacture ?: null,
            $purchase->make ?: '',
            $purchase->model ?: '',
            $purchase->variant ?: '',
            MoneyData::from($purchase->purchase_price),
            MoneyData::from($purchase->cash_deposit),
            MoneyData::from($purchase->trade_in_amount),
            $purchase->trade_in_description ?: '',
            MoneyData::from($purchase->payout_amount),
            $purchase->payout_to ?: '',
            MoneyData::from($purchase->required_loan_amount),
            $purchase->vin ?: '',
            $purchase->engine_number ?: '',
            $purchase->registration_number ?: '',
            $purchase->registration_state ?: '',
            $purchase->build_date ?: null,
            $purchase->compliance_date ?: null,
            $purchase->colour ?: '',
            $purchase->odometer ?: null,
            $purchase->hin ?: '',
            $purchase->hours ?: null,
            $purchase->serialNumber ?: '',
        );
    }
}
