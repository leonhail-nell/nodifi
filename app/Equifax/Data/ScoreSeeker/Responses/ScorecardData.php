<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker\Responses;

use App\Data\Data;
use Illuminate\Support\Arr;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Vyuldashev\XmlToArray\XmlToArray;

#[TypeScript]
class ScorecardData extends Data
{
    public function __construct(
        public ?string $equifaxId,

        #[DataCollectionOf(ScoreData::class)]
        public DataCollection $scores,
    ) {
    }

    public static function fromString(string $xml): self
    {
        $result = XmlToArray::convert($xml)['soapenv:Envelope']['soapenv:Body'] ?? [];

        return static::fromScorecard($result);
    }

    public static function fromScorecard(array $result): self
    {
        return new self(
            equifaxId: Arr::get($result, 'vs:response.vs:product-header.vs:enquiry-id'),
            scores: ScoreData::fromArray($result)
        );
    }
}
