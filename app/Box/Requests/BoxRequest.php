<?php

namespace App\Box\Requests;

use App\Box\Connector\BoxConnector;
use Exception;
use Illuminate\Support\Facades\Cache;
use Sammyjo20\Saloon\Http\Auth\TokenAuthenticator;
use Sammyjo20\Saloon\Http\SaloonRequest;
use Sammyjo20\Saloon\Interfaces\AuthenticatorInterface;
use Sammyjo20\Saloon\Traits\AuthenticatesRequests;

abstract class BoxRequest extends SaloonRequest
{
    use AuthenticatesRequests;

    protected ?string $connector = BoxConnector::class;

    public function defaultAuth(): ?AuthenticatorInterface
    {
        return new TokenAuthenticator($this->getToken());
    }

    public function defaultHeaders(): array
    {
        return [
            'as-user' => config('boxapi.app_user_id'),
        ];
    }

    private function getToken(): string
    {
        return Cache::remember('box_token', 30, function () {
            $response = TokenRequest::make()->send();

            if (! $response->successful()) {
                throw new Exception("Can't get the access_token for this user configuration");
            }

            return $response->dto();
        });
    }
}
