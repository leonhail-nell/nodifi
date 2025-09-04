<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\Autopay\Enums;

enum LoanToValueRatio: string
{
    case Standard = '<=90%';

    case High = '>90%-110%';

    case VeryHigh = '>110%-130%';

    public static function fromLtvOffRetail(float $ltvOffRetail): self
    {
        return match (true) {
            $ltvOffRetail < 2 => self::High,
            $ltvOffRetail <= 90 => self::Standard,
            $ltvOffRetail > 90 && $ltvOffRetail <= 110 => self::High,
            default => self::VeryHigh,
        };
    }
}
