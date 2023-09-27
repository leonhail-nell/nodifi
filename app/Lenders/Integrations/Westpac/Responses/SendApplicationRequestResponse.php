<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Responses;

use Illuminate\Support\Arr;
use Saloon\Http\Response;

class SendApplicationRequestResponse extends Response
{
    public string $applicationId;

    public string $applicationName;

    public string $passport;

    public string $url;

    public function json(string|int|null $key = null, mixed $default = null): mixed
    {
        if (($response = $this->xml()) === false) {
            return $this->body();
        }

        $response = $response
            ->xpath('//s:Envelope/s:Body')[0]
            ->SendApplicationRequestResponse
            ->SendApplicationRequestResult;

        return Arr::get([
            'applicationId' => (string) $response->ApplicationId,
            'applicationName' => (string) $response->ApplicationName,
            'passport' => (string) $response->Passport,
            'url' => (string) $response->Url,
        ], $key, $default);
    }
}
