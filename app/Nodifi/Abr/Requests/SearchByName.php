<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Requests;

use App\Enums\AuState;
use App\Nodifi\Abr\Responses\SearchByNameResponse;
use Illuminate\Support\Collection;
use Saloon\Contracts\Response;
use Saloon\Enums\Method;
use Saloon\Http\Request;

class SearchByName extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly ?AuState $state,
        protected readonly string $searchTerm = '',
        protected readonly bool $activeAbn = false,
        protected readonly string $postcode = '',
    ) {}

    public function resolveEndpoint(): string
    {
        return '/ABRSearchByNameAdvancedSimpleProtocol2017';
    }

    public function defaultQuery(): array
    {
        $stateParams = Collection::make(AuState::cases())
            ->mapWithKeys(fn (AuState $state) => [$state->value => 'N']);

        if ($this->state) {
            $stateParams->put($this->state->value, 'Y');
        }

        return [
            'name' => $this->searchTerm,
            'postcode' => $this->postcode,
            'legalName' => 'Y',
            'tradingName' => 'Y',
            'businessName' => 'Y',
            'activeABNsOnly' => $this->activeAbn ? 'Y' : 'N',
            'searchWidth' => 'typical',
            'minimumScore' => '',
            'maxSearchResults' => '500',
            ...$stateParams,
        ];
    }

    public function createDtoFromResponse(Response $response): SearchByNameResponse
    {
        return SearchByNameResponse::fromAbr($response);
    }
}
