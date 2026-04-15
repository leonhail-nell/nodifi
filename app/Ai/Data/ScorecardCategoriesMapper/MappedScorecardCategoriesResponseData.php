<?php

declare(strict_types=1);

namespace App\Ai\Data\ScorecardCategoriesMapper;

use App\Ai\Concerns\StructuredResponses;
use Illuminate\Support\Collection;
use Laravel\Ai\Responses\AgentResponse;

final readonly class MappedScorecardCategoriesResponseData
{
    use StructuredResponses;

    /**
     * @param  Collection<int, MappedScorecardYearData>  $data
     */
    public function __construct(
        public Collection $data,
    ) {}

    public static function fromScorecardCategoriesMapperResponse(AgentResponse $response): self
    {
        $data = self::structuredResponse($response);

        return new self(
            data: collect($data['Data'])
                ->map(MappedScorecardYearData::fromScorecardCategoriesMapperResponse(...)),
        );
    }
}
