<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Requests;

use App\Nodifi\Abr\Responses\NameSearchResponse;
use Saloon\Contracts\Response;

final class SearchByName extends SearchRequest
{
    public function resolveEndpoint(): string
    {
        return '/ABRSearchByNameAdvancedSimpleProtocol2017';
    }

    public function defaultQuery(): array
    {
        return [
            'name' => $this->searchTerm,
            'postcode' => '',
            'legalName' => 'Y',
            'tradingName' => 'Y',
            'businessName' => 'Y',
            'activeABNsOnly' => 'N',
            'NSW' => 'Y',
            'SA' => 'Y',
            'ACT' => 'Y',
            'VIC' => 'Y',
            'WA' => 'Y',
            'NT' => 'Y',
            'QLD' => 'Y',
            'TAS' => 'Y',
            'searchWidth' => 'typical',
            'minimumScore' => '',
            'maxSearchResults' => '200',
        ];
    }

    public function createDtoFromResponse(Response $response): mixed
    {
        return NameSearchResponse::fromAbr($response);
    }
}
