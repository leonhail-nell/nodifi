<?php

declare(strict_types=1);

namespace App\Insights\Data;

use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

final class CreditInformationInsight extends Insight
{
    public function __construct(
        #[DataCollectionOf(CreditScore::class)]
        public DataCollection $scores,
    ) {}
}
