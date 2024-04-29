<?php

declare(strict_types=1);

namespace App\ApplicationForms\Middleware;

use App\Models\Application\Application;
use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use RuntimeException;

class AuthorizeApplicationForms
{
    public function __invoke(Request $request, Closure $next)
    {
        if ($request->routeIs('api.v2.applications.store', 'api.v2.applications.index')) {
            // Creating an application and viewing all applications is an
            // exception to the standard application authorization.
            return $next($request);
        }

        throw_if(
            empty($application = $request->route('application')),
            new RuntimeException('No application in context!')
        );

        throw_unless(
            $this->isAuthorised($request, $application),
            new AuthorizationException()
        );

        return $next($request);
    }

    public function isAuthorised(Request $request, Application $application): bool
    {
        return match ($request->method()) {
            Request::METHOD_GET => $request->user()->can('view', $application),
            default => $request->user()->can('update', $application)
        };
    }
}
