<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Requests;

use App\Nodifi\SimpleKyc\Verify\Resources\SearchApiResponse;
use Sammyjo20\Saloon\Http\SaloonResponse;

class Search extends Request
{
    // Unused API parameter that must be supplied.
    private const SEARCH_WHERE = 'e';

    // This can be changed to "v" to return extra fields.
    private const ENTITY_TYPE_RESPONSE = 's';

    // This can only be AU.
    private const COUNTRY_CODE = 'AU';

    public function __construct(
        private string $searchTerm,
    ) {
    }

    public function defineEndpoint(): string
    {
        return '/search';
    }

    protected function castToDto(SaloonResponse $response): SearchApiResponse
    {
        return SearchApiResponse::make($response->json());
    }

    public function defaultData(): array
    {
        return [
            'search' => $this->searchTerm,
            'searchWhere' => static::SEARCH_WHERE,
            'entityTypeResponse' => static::ENTITY_TYPE_RESPONSE,
            'country' => static::COUNTRY_CODE,
        ];
    }
}
