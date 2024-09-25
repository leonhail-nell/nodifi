<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Responses;

use App\Nodifi\Abr\Data\SearchResult;
use Saloon\Contracts\Response;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class SearchByNameResponse extends SearchApiResponse
{
    public int $numberOfRecords;

    #[DataCollectionOf(SearchResult::class)]
    public DataCollection $results;

    public static function fromAbr(Response $response): self
    {
        $results = static::extractResults($response, static::entity());

        return static::from([
            'numberOfRecords' => (int) ($results['numberOfRecords']),
            'results' => collect($results['searchResultsRecord'] ?? [])
                ->map(fn (array $record) => SearchResult::from(static::prepare($record)))
                ->values()
                ->all(),
        ]);
    }

    protected static function entity(): string
    {
        return 'searchResultsList';
    }

    protected static function prepare(array $record): array
    {
        $record['ABN'] = static::normaliseToArray($record, 'ABN');
        $record['legalName'] = static::normaliseToArray($record, 'legalName');
        $record['mainName'] = static::normaliseToArray($record, 'mainName');
        $record['mainTradingName'] = static::normaliseToArray($record, 'mainTradingName');
        $record['otherTradingName'] = static::normaliseToArray($record, 'otherTradingName');
        $record['PBIEName'] = static::normaliseToArray($record, 'PBIEName');
        $record['AWEFName'] = static::normaliseToArray($record, 'AWEFName');
        $record['businessName'] = static::normaliseToArray($record, 'businessName');
        $record['dgrFundName'] = static::normaliseToArray($record, 'dgrFundName');
        $record['mainBusinessPhysicalAddress'] = static::normaliseToArray($record, 'mainBusinessPhysicalAddress');

        return $record;
    }
}
