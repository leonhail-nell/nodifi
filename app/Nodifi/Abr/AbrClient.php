<?php

declare(strict_types=1);

namespace App\Nodifi\Abr;

use App\Nodifi\Abr\Connectors\AbrConnector;
use App\Nodifi\Abr\Exceptions\AbrClientException;
use App\Nodifi\Abr\Requests\SearchByAbn;
use App\Nodifi\Abr\Requests\SearchByAcn;
use App\Nodifi\Abr\Requests\SearchByName;
use App\Nodifi\Abr\Requests\SearchRequest;
use App\Nodifi\Abr\Responses\AbnSearchResponse;
use Saloon\Contracts\Response as SaloonResponse;

class AbrClient
{
    public function __construct(
        private readonly AbrConnector $connector,
    ) {
    }

    public function searchByName(string $searchTerm): mixed
    {
        return $this->request(
            SearchByName::make($searchTerm)
        )->dto();
    }

    public function searchByAbn(string $searchTerm): AbnSearchResponse
    {
        return $this->request(
            SearchByAbn::make($searchTerm)
        )->dto();
    }

    public function searchByAcn(string $searchTerm): mixed
    {
        return $this->request(
            SearchByAcn::make($searchTerm)
        )->dto();
    }

    private function request(SearchRequest $request): SaloonResponse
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
