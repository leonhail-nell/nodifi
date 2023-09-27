<?php

declare(strict_types=1);

namespace App\Box\Requests;

use App\Box\Connector\BoxAuthenticationConnector;
use Saloon\Contracts\Body\HasBody;
use Saloon\Contracts\Response;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasFormBody;
use Saloon\Traits\Request\HasConnector;

/**
 * https://developer.box.com/guides/authentication/tokens/downscope/
 */
class DownscopeTokenRequest extends Request implements HasBody
{
    use HasConnector;
    use HasFormBody;

    protected ?string $connector = BoxAuthenticationConnector::class;

    protected Method $method = Method::POST;

    public function __construct(
        private string $token = '',
        private string $folderId = '',
        private array $scopes = [],
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/';
    }

    protected function defaultBody(): array
    {
        $payload = [
            'subject_token' => $this->token,
            'subject_token_type' => 'urn:ietf:params:oauth:token-type:access_token',
            'scope' => collect($this->scopes)->map->value->implode(' '),
            'grant_type' => 'urn:ietf:params:oauth:grant-type:token-exchange',
        ];

        if ($this->folderId) {
            $payload['resource'] = sprintf('https://api.box.com/2.0/folders/%s', $this->folderId);
        }

        return $payload;
    }

    public function createDtoFromResponse(Response $response): mixed
    {
        return $response->json('access_token');
    }
}
