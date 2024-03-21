<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker\Responses;

use App\Data\Data;
use App\Equifax\Enums\InterfaceScoreCard;
use App\Equifax\Enums\ScoreCardId;
use App\Equifax\Exceptions\ScoreSeekerClientException;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Spatie\ArrayToXml\ArrayToXml;
use Spatie\LaravelData\DataCollection;

class ScoreData extends Data
{
    public function __construct(
        public InterfaceScoreCard $scoreCardId,
        public string $riskOdd,
        public string $score,
    ) {
    }

    /**
     * @return \Spatie\LaravelData\DataCollection<array-key, \App\Equifax\Data\ScoreSeeker\Responses\ScoreData>
     */
    public static function fromArray(array $result): DataCollection
    {
        static::ensureValidResponse($result);

        $scores = Arr::get($result, 'vs:response.vs:score-data.vs:score') ?: [];

        // If there is only a single vs:score, we'll get the inner array item.
        // For consistency with multiple results, make this a nested array.
        if ((array_keys($scores)[0] ?? null) !== 0) {
            $scores = [$scores];
        }

        return static::collection(collect($scores)->filter()->map(function (array $score) {
            return new static(
                scoreCardId: ScoreCardId::from(Arr::get($score, 'vs:scorecard._attributes.id'))->toInterfaceScoreCard(),
                riskOdd: Arr::get($score, 'vs:risk-odds'),
                score: Arr::get($score, 'vs:score-masterscale'),
            );
        })->values());
    }

    /**
     * @throws \App\Equifax\Exceptions\ScoreSeekerClientException
     */
    private static function ensureValidResponse(array $result)
    {
        $xml = (new ArrayToXml($result))
            ->prettify()
            ->dropXmlDeclaration()
            ->toXml();

        throw_if(
            Arr::exists($result, 'soapenv:Fault'),
            ScoreSeekerClientException::invalidRequest($result, Response::HTTP_BAD_REQUEST, $xml),
        );

        throw_if(
            Arr::exists($result['vs:response'], 'vs:general-messages'),
            ScoreSeekerClientException::notFound($result, Response::HTTP_NOT_FOUND, $xml)
        );

        throw_if(
            Arr::exists($result['vs:response'], 'vs:errors'),
            ScoreSeekerClientException::unsupportedScorecardId($result, Response::HTTP_BAD_REQUEST, $xml)
        );
    }
}
