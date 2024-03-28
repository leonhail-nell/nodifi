<?php

declare(strict_types=1);

namespace App\Equifax\Data\EquifaxApply;

use App\Data\Data;
use App\Equifax\Enums\EquifaxApplyScorecardId;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\MapOutputName;

class ScorecardIdData extends Data
{
    public function __construct(
        /** @var \App\Equifax\Enums\EquifaxApplyScorecardId[] */
        #[MapOutputName('ved:scorecard-id')]
        public array $scorecardId,
    ) {
    }

    public static function prepareForPipeline(Collection $properties): Collection
    {
        $properties['scorecardId'] = EquifaxApplyScorecardId::fromCollection($properties);

        return $properties;
    }
}
