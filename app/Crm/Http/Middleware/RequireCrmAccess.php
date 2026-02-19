<?php

declare(strict_types=1);

namespace App\Crm\Http\Middleware;

use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireCrmAccess
{
    /**
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->authenticatedUser();

        throw_unless(
            condition: $user->isNodifiUser() && ($user->defaultGroup?->can_access_new_crm ?: false),
            exception: new AuthorizationException('You do not have access to the NewCRM.'),
        );

        return $next($request);
    }
}
