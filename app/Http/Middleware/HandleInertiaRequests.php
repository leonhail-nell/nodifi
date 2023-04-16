<?php

namespace App\Http\Middleware;

use App\Http\Resources\Tenant;
use App\Http\Resources\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    public function share(Request $request): array
    {
        return collect(parent::share($request))
            ->merge([
                'tenant' => Tenant::make(tenant()),
                'user' => (Auth::check()) ? User::make(Auth::user()) : null,
            ])
            ->reject(fn ($value) => is_null($value))
            ->toArray();
    }
}
