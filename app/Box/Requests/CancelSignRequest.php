<?php

declare(strict_types=1);

namespace App\Box\Requests;

use App\Box\Connector\BoxConnector;
use App\Box\DataTransferObjects\SignRequest;
use Saloon\Contracts\Response;
use Saloon\Enums\Method;

class CancelSignRequest extends BoxRequest
{
    protected ?string $connector = BoxConnector::class;

    protected Method $method = Method::POST;

    public function __construct(private string $signRequestId)
    {
    }

    public function resolveEndpoint(): string
    {
        return "/sign_requests/{$this->signRequestId}/cancel";
    }

    public function createDtoFromResponse(Response $response): mixed
    {
        return new SignRequest(
            id: $response->json('id'),
            url: $response->json('signers.1.embed_url'),
            status: $response->json('status')
        );
    }
}
