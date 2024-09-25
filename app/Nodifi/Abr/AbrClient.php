<?php

declare(strict_types=1);

namespace App\Nodifi\Abr;

use App\Enums\AuState;
use App\Nodifi\Abr\Connectors\AbrConnector;
use App\Nodifi\Abr\Exceptions\AbrClientException;
use App\Nodifi\Abr\Requests\SearchByAbn;
use App\Nodifi\Abr\Requests\SearchByAcn;
use App\Nodifi\Abr\Requests\SearchByName;
use App\Nodifi\Abr\Responses\AbnSearchResponse;
use App\Nodifi\Abr\Responses\AcnSearchResponse;
use App\Nodifi\Abr\Responses\SearchByNameResponse;
use Saloon\Contracts\Response as SaloonResponse;
use Saloon\Http\Request;

class AbrClient
{
    public function __construct(
        private readonly AbrConnector $connector,
    ) {}

    public function searchByName(string $searchTerm, bool $activeAbn, ?AuState $state, string $postcode): SearchByNameResponse
    {
        return $this->request(
            new SearchByName(
                searchTerm: $searchTerm,
                activeAbn: $activeAbn,
                state: $state,
                postcode: $postcode
            )
        )->dto();
    }

    public function searchByAbn(string $searchTerm): AbnSearchResponse
    {
        return $this->request(
            new SearchByAbn(
                searchTerm: $searchTerm
            )
        )->dto();
    }

    public function searchByAcn(string $searchTerm): AcnSearchResponse
    {
        return $this->request(
            new SearchByAcn(
                searchTerm: $searchTerm
            )
        )->dto();
    }

    private function request(Request $request): SaloonResponse
    {
        $response = $this->connector->send($request);

        throw_if(
            $response->serverError(),
            AbrClientException::serverError($response->body(), $response->status())
        );

        // Sometimes a response will return a 200 status code with a xml response
        throw_if(
            isset($response->xml()->response->exception),
            AbrClientException::serverError((string) $response->xml()->response->exception->exceptionDescription)
        );

        return $response;
    }
}
