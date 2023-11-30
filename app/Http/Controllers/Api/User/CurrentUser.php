<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\User;

use App\Data\TenantData;
use App\Data\UserData;
use Illuminate\Http\Request;

class CurrentUser
{
    public function __invoke(Request $request)
    {
        return [
            'user' => UserData::from($request->user()),
            'tenant' => TenantData::fromTenant(tenant()),
        ];
    }
}
