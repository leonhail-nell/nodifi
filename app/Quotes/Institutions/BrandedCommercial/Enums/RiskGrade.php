<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\BrandedCommercial\Enums;

use App\Quotes\Enums\CreditHistory;
use App\Quotes\Enums\EmploymentType;

enum RiskGrade: string
{
    case Prime = 'Prime';

    case Plus = 'Plus';

    public static function fromEmployment(?string $employmentType, int $termCurrentEmployment): self
    {
        return match (true) {
            EmploymentType::tryFromNull($employmentType) !== EmploymentType::Casual,
            $termCurrentEmployment > 12 => self::Prime,
            default => self::Plus,
        };
    }

    public static function fromClientAge(int $clientAge): self
    {
        return $clientAge < 19 ? self::Plus : self::Prime;
    }

    public static function fromCreditHistory(string $creditHistory): self
    {
        return CreditHistory::tryFrom($creditHistory) === CreditHistory::NoInfringements ? self::Prime : self::Plus;
    }

    public static function fromBankruptcyStatus(bool $isPreviousBankrupt): self
    {
        return $isPreviousBankrupt ? self::Plus : self::Prime;
    }

    public static function fromCreditScoreAndDeposit(int $creditScore, float $deposit): self
    {
        if (empty($creditScore) || $creditScore > 600) {
            return self::Prime;
        }

        return $deposit >= 20 ? self::Prime : self::Plus;
    }

    public function isPrime(): bool
    {
        return $this === self::Prime;
    }

    public function isPlus(): bool
    {
        return $this === self::Plus;
    }
}
