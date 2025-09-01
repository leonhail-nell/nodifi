<?php

declare(strict_types=1);

namespace App\Insights\Data\Responses;

use App\Data\Data;
use App\Enums\CreditScoreType;
use App\Insights\Data\CreditScore;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class CreditScoreData extends Data
{
    public function __construct(
        public CreditScoreType $type,
        public int $score,
    ) {}

    public static function fromCreditScore(CreditScore $creditScore): self
    {
        return new self(
            type: $creditScore->type,
            score: $creditScore->score,
        );
    }
}
