<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Data\TenantData;
use App\Data\UserData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    public function share(Request $request): array
    {
        return tenancy()->initialized ? collect(parent::share($request))
            ->merge([
                'notification' => $request->session()->get('notification'),
                'tenant' => TenantData::fromTenant(tenant()),
                'user' => Auth::check()
                    ? UserData::fromUser(Auth::user())
                    : UserData::empty(),
                'route' => Route::currentRouteName(),
                'afx' => isAfx(),
                'nodifi' => isNodifi(),
            ])
            ->toArray() : [];
    }
}
