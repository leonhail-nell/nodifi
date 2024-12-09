<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Data\Responses;

use App\Equifax\Data\EquifaxResponseData;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;

class ShareStructureData extends EquifaxResponseData
{
    public function __construct(
        public string $type,
        public string $class,
        public string $shares,
        public ?Money $totalAmountPaid,
        public ?Money $totalAmountDue,
    ) {}

    public static function fromArray(array $array): self
    {
        return new self(
            type: Arr::get($array, '_attributes.detail-type', ''),
            class: Arr::get($array, 'ns7:class-title', ''),
            shares: Arr::get($array, 'ns7:shares-issued', ''),
            totalAmountPaid: Money::makeWhen(Arr::get($array, 'ns7:total-amount-paid')),
            totalAmountDue: Money::makeWhen(Arr::get($array, 'ns7:total-amount-due')),
        );
    }
}
