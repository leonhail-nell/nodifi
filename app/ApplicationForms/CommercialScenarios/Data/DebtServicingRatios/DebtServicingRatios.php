<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios;

use App\Data\Data;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class DebtServicingRatios extends Data
{
    public function __construct(
        #[DataCollectionOf(Period::class)]
        public DataCollection $years,
        #[DataCollectionOf(ProposedCommitment::class)]
        public DataCollection $proposedCommitments,
    ) {
    }
}
