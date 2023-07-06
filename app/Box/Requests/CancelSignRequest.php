<?php

declare(strict_types=1);

namespace App\Box\Requests;

use App\Box\Connector\BoxConnector;
use App\Box\DataTransferObjects\SignRequest;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;

class CancelSignRequest extends BoxRequest
{
    use CastsToDto;

    protected ?string $connector = BoxConnector::class;

    protected ?string $method = 'POST';

    public function __construct(private string $signRequestId)
    {
    }

    public function defineEndpoint(): string
    {
        return "/sign_requests/{$this->signRequestId}/cancel";
    }

    protected function castToDto(SaloonResponse $response): SignRequest
    {
        return new SignRequest(
            id: $response->json('id'),
            url: $response->json('signers.1.embed_url'),
            status: $response->json('status')
        );
    }
}
