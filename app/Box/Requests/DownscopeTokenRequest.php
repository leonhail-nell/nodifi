<?php

declare(strict_types=1);

namespace App\Box\Requests;

use App\Box\Connector\BoxAuthenticationConnector;
use Sammyjo20\Saloon\Http\SaloonRequest;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;
use Sammyjo20\Saloon\Traits\Plugins\HasFormParams;

/**
 * https://developer.box.com/guides/authentication/tokens/downscope/
 */
class DownscopeTokenRequest extends SaloonRequest
{
    use CastsToDto;
    use HasFormParams;

    protected ?string $connector = BoxAuthenticationConnector::class;

    protected ?string $method = 'POST';

    public function __construct(
        private string $token = '',
        private string $folderId = '',
        private array $scopes = [],
    ) {
    }

    public function defineEndpoint(): string
    {
        return '/';
    }

    public function defaultData(): array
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

    protected function castToDto(SaloonResponse $response): ?string
    {
        return $response->json('access_token');
    }
}
