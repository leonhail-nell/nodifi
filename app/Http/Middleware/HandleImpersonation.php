<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Nodifi\Enum\RoleName;
use App\User;
use App\Values\ImpersonationToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class HandleImpersonation
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->hasSession()) {
            return $next($request);
        }

        $token = ImpersonationToken::resolve($request);

        if (! $token instanceof ImpersonationToken) {
            ImpersonationToken::clear($request);

            return $next($request);
        }

        /** @var User|null $impersonator */
        $impersonator = User::query()->find($token->impersonatorId);

        if (! $impersonator instanceof User || ! $impersonator->userSetting?->can_impersonate_users) {
            ImpersonationToken::clear($request);

            return $next($request);
        }

        /** @var User|null $impersonatedUser */
        $impersonatedUser = User::query()->find($token->impersonatedUserId);

        if ($impersonatedUser instanceof User) {
            if ($impersonatedUser->hasRole(RoleName::Admin)) {
                ImpersonationToken::clear($request);

                return $next($request);
            }

            Auth::guard('web')->setUser($impersonatedUser);
        } else {
            ImpersonationToken::clear($request);
        }

        return $next($request);
    }
}
