<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;

final class FeesType extends DataTransferObject
{
    public ?Enum\FeesType $feesType;

    public ?Money $amount;

    public ?Enum\PaymentPeriod\PeriodUnit $periodUnit;

    public ?string $description;

    public ?LenderType $lender;

    public ?YesNo $feeFinanced;

    public ?YesNo $GSTTaxable;

    public ?YesNo $feeDisclosed;

    public ?Money $feeGST;

    public ?Money $amountNonGST;

    public ?string $accountToBeCharged;

    public ?AccountType $account;

    public static function establishmentFee(?float $fee): self
    {
        return self::ofType(Enum\FeesType::EstablishmentFee, $fee);
    }

    public static function ofType(Enum\FeesType $type, ?float $amount): self
    {
        return new self([
            'feesType' => $type,
            'amount' => Money::make($amount),
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(parent::toArray()));
    }
}
