<?php

declare(strict_types=1);

namespace App\MyCRM;

use App\Enums\RequestHeader;
use App\MyCRM\Exceptions\MyCrmRequestException;
use DateTimeImmutable;
use DateTimeInterface;
use Illuminate\Container\Attributes\Config;
use RuntimeException;
use Saloon\Helpers\OAuth2\OAuthConfig;
use Saloon\Http\Auth\AccessTokenAuthenticator;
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
        #[SensitiveParameter]
        #[Config('services.mycrm.nodifi.url')]
        private readonly string $baseUrl,
        #[SensitiveParameter]
        #[Config('services.mycrm.auth.url')]
        private readonly string $tokenEndpoint,
        #[SensitiveParameter]
        #[Config('services.mycrm.nodifi.client_id')]
        private readonly string $clientId,
        #[SensitiveParameter]
        #[Config('services.mycrm.nodifi.client_secret')]
        private readonly string $clientSecret,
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

        if (cache()->has('mycrm:access_token')) {
            /** @var array{access_token: string, refresh_token: string|null, expires_at: string|null} */
            $cached = cache('mycrm:access_token');

            $pendingRequest->authenticate(new AccessTokenAuthenticator(
                accessToken: $cached['access_token'],
                refreshToken: $cached['refresh_token'],
                expiresAt: isset($cached['expires_at']) ? new DateTimeImmutable($cached['expires_at']) : null,
            ));

            return;
        }

        /** @var \Saloon\Http\Auth\AccessTokenAuthenticator */
        $token = $this->getAccessToken();

        cache()->remember('mycrm:access_token', $token->expiresAt, fn () => [
            'access_token' => $token->accessToken,
            'refresh_token' => $token->refreshToken,
            'expires_at' => $token->expiresAt?->format(DateTimeInterface::ATOM),
        ]);

        $pendingRequest->authenticate($token);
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
            throw new RuntimeException(sprintf('`%s` header is not set', RequestHeader::MyCrmOnBehalfOfUser->value));
        }

        return parent::send($request, $mockClient, $handleRetry);
    }

    protected function defaultHeaders(): array
    {
        return array_filter([
            RequestHeader::MyCrmOnBehalfOfUser->value => isset($this->userId) ? $this->userId : null,
        ]);
    }

    protected function defaultOauthConfig(): OAuthConfig
    {
        return OAuthConfig::make()
            ->setClientId($this->clientId)
            ->setClientSecret($this->clientSecret)
            ->setDefaultScopes($this->scopes)
            ->setTokenEndpoint($this->tokenEndpoint)
            ->setAllowBaseUrlOverride();
    }
}
