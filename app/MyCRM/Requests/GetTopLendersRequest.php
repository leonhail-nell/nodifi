<?php

declare(strict_types=1);

namespace App\MyCRM\Requests;

use App\MyCRM\Data\TopLenders;
use Saloon\Contracts\Response as SaloonResponse;
use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetTopLendersRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(protected int $brokerId) {}

    public function resolveEndpoint(): string
    {
        return "/broker/{$this->brokerId}/top-lenders";
    }

    public function createDtoFromResponse(SaloonResponse $response): TopLenders
    {
        return TopLenders::fromTopLendersResponse($response->json());
    }
}
