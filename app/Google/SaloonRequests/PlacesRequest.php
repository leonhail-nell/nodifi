<?php

declare(strict_types=1);

namespace App\Google\SaloonRequests;

use App\Google\Connector\PlacesConnector;
use App\Google\Data\Place;
use Illuminate\Http\Response;
use Saloon\Contracts\Response as SaloonResponse;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Request\HasConnector;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class PlacesRequest extends Request
{
    use HasConnector;

    protected string $connector = PlacesConnector::class;

    protected Method $method = Method::GET;

    public function __construct(protected string $placeId)
    {
    }

    public function resolveEndpoint(): string
    {
        return "/{$this->placeId}";
    }

    public function getRequestException(SaloonResponse $response, ?Throwable $senderException): ?Throwable
    {
        if ($response->status() === Response::HTTP_BAD_REQUEST) {
            return new HttpException(
                Response::HTTP_BAD_REQUEST,
                $response?->json('error.message') ?? 'Unable to complete Places request.'
            );
        }

        return null;
    }

    public function createDtoFromResponse(SaloonResponse $response): Place
    {
        return Place::from($response->json());
    }
}
