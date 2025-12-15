<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Concerns;

use App\Models\Passport\Client;
use Illuminate\Support\Facades\Auth;
use Laravel\Passport\Guards\TokenGuard;

trait HasTokenClient
{
    protected function client(): Client
    {
        /** @var \App\Models\Passport\Client */
        $client = $this->guard()->client();

        return $client;
    }

    protected function guard(?string $name = 'api'): TokenGuard
    {
        $guard = Auth::guard($name);

        throw_unless($guard instanceof TokenGuard, 'Invalid authentication guard.');

        return $guard;
    }
}
