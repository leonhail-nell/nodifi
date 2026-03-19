<?php

namespace App\Box\Connector;

use App\Box\Requests\TokenRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Date;
use Saloon\Http\Connector;
use Saloon\Http\PendingRequest;

class BoxConnector extends Connector
{
    public function resolveBaseUrl(): string
    {
        return config('boxapi.url');
    }

    public function boot(PendingRequest $pendingRequest): void
    {
        $token = Cache::remember('box_token', Date::now()->addSeconds(30), function () {
            return retry(3, fn () => TokenRequest::make()->send()->throw()->json('access_token'));
        });

        $pendingRequest->withTokenAuth($token);
    }
}
