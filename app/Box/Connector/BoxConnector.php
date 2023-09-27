<?php

namespace App\Box\Connector;

use App\Box\Requests\TokenRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Date;
use Saloon\Contracts\PendingRequest;
use Saloon\Http\Connector;

class BoxConnector extends Connector
{
    public function resolveBaseUrl(): string
    {
        return config('boxapi.url');
    }

    public function boot(PendingRequest $pendingRequest): void
    {
        $token = Cache::remember('box_token', Date::now()->addSeconds(30), function () {
            return TokenRequest::make()->send()->json('access_token');
        });

        $pendingRequest->withTokenAuth($token);
    }
}
