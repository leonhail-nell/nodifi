<?php

declare(strict_types=1);

namespace App\MyCRM;

use App\MyCRM\Exceptions\MyCrmRequestException;
use RuntimeException;
use Saloon\Helpers\OAuth2\OAuthConfig;
use Saloon\Http\Auth\NullAuthenticator;
use Saloon\Http\Connector;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Saloon\Http\PendingRequest;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\OAuth2\ClientCredentialsGrant;
use Saloon\Traits\Plugins\AlwaysThrowOnErrors;
use SensitiveParameter;
use Throwable;

class MyCrm extends Connector
{
    use AlwaysThrowOnErrors;
    use ClientCredentialsGrant;

    private int $userId;

    /**
     * @param  string[]  $scopes
     */
    public function __construct(
        #[SensitiveParameter] private readonly string $baseUrl,
        #[SensitiveParameter] private readonly string $tokenEndpoint,
        #[SensitiveParameter] private readonly string $clientId,
        #[SensitiveParameter] private readonly string $clientSecret,
        private readonly array $scopes = ['nodifi.integrations.api'],
    ) {}

    public function boot(PendingRequest $pendingRequest): void
    {
        // If the request has already established its own authenticator
        // we will skip making an implicit bearer token request here.
        if (! is_null($pendingRequest->getAuthenticator())) {
            return;
        }

        if ($pendingRequest->getRequest() instanceof GetClientCredentialsTokenRequest) {
            return;
        }

        $pendingRequest->authenticate(
            $this->getAccessToken() // @phpstan-ignore-line
        );
    }

    public function brokers(): Resources\BrokerResource
    {
        return new Resources\BrokerResource($this);
    }

    public function engagements(): Resources\EngagementsResource
    {
        return new Resources\EngagementsResource($this);
    }

    public function entities(): Resources\Contacts\EntityResource
    {
        return new Resources\Contacts\EntityResource($this);
    }

    public function health(): Resources\HealthResource
    {
        return new Resources\HealthResource($this);
    }

    public function income(): Resources\IncomeResource
    {
        return new Resources\IncomeResource($this);
    }

    public function people(): Resources\Contacts\PersonResource
    {
        return new Resources\Contacts\PersonResource($this);
    }

    public function onBehalfOfUser(int $userId): self
    {
        $this->userId = $userId;

        return $this;
    }

    public function resolveBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function getRequestException(Response $response, ?Throwable $senderException): ?Throwable
    {
        return MyCrmRequestException::fromSaloonResponse($response);
    }

    public function send(Request $request, ?MockClient $mockClient = null, ?callable $handleRetry = null): Response
    {
        if ((! isset($this->userId) || blank($this->userId)) &&
            ! $request->getAuthenticator() instanceof NullAuthenticator
        ) {
            throw new RuntimeException('`X-On-Behalf-Of-User-Id` header is not set');
        }

        return parent::send($request, $mockClient, $handleRetry);
    }

    protected function defaultHeaders(): array
    {
        return array_filter([
            'X-On-Behalf-Of-User-Id' => isset($this->userId) ? $this->userId : null,
        ]);
    }

    protected function defaultOauthConfig(): OAuthConfig
    {
        return OAuthConfig::make()
            ->setClientId($this->clientId)
            ->setClientSecret($this->clientSecret)
            ->setDefaultScopes($this->scopes)
            ->setTokenEndpoint($this->tokenEndpoint);
    }
}
