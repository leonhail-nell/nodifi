<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\User;

use App\Data\TenantData;
use App\Data\UserData;
use App\User;
use App\Values\ImpersonationToken;
use Illuminate\Http\Request;

class CurrentUser
{
    public function __invoke(Request $request)
    {
        $token = ImpersonationToken::resolve($request);
        $isImpersonating = filled($token);
        $impersonatorName = null;

        if ($isImpersonating) {
            /** @var User|null $impersonator */
            $impersonator = User::query()->find($token->impersonatorId);
            $impersonatorName = $impersonator?->name;
        }

        return [
            'user' => UserData::from($request->user()),
            'tenant' => TenantData::default(),
            'impersonation' => $isImpersonating ? [
                'active' => true,
                'impersonatorName' => $impersonatorName,
            ] : null,
        ];
    }
}
