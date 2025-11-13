<?php

declare(strict_types=1);

namespace App\ApplicationForms\Middleware;

use App\Models\Application\Application;
use App\User;
use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;

class AuthorizeApplicationForms
{
    const REFERRER_LOCKED_ROUTES_WHITELIST = [
        'api.v2.applications.enablement.quotes.store',
        'api.v2.applications.enablement.quotes.destroy',
        'api.v2.applications.enablement.print-business-application.store',
        'api.v2.applications.enablement.print-individual-application.store',
        'api.v2.calculators.structured-payments.calculator.create-or-update',
    ];

    const CUSTOMER_LOCKED_ROUTES_WHITELIST = [
        'api.v2.applications.customer.document-collection.upload',
        'api.v2.applications.customer.document-collection.finish',
    ];

    public function __invoke(Request $request, Closure $next)
    {
        /** @var \App\Models\Application\Application|null $application */
        $application = $request->route('application');

        throw_if(is_null($application), 'No application in context!');

        throw_unless(
            $this->isAuthorised($request, $application),
            new AuthorizationException()
        );

        return $next($request);
    }

    private function isAuthorised(Request $request, Application $application): bool
    {
        return match (true) {
            is_null($request->user()) => false,
            $request->getMethod() === Request::METHOD_GET => $request->user()->can('view', $application),
            $this->isLockedRoute($request, $application, $request->user()) => false,
            default => $request->user()->can('update', $application)
        };
    }

    private function isLockedRoute(Request $request, Application $application, User $user): bool
    {
        return $this->referrerHasNoAccess($request, $application, $user)
            || $this->customerHasNoAccess($request, $application, $user);
    }

    private function referrerHasNoAccess(Request $request, Application $application, User $user): bool
    {
        return $application->isLocked()
            && $application->isReferredBy($user)
            && ! $application->hasCreditOfficer($user)
            && ! $request->routeIs(self::REFERRER_LOCKED_ROUTES_WHITELIST);
    }

    private function customerHasNoAccess(Request $request, Application $application, User $user): bool
    {
        return $user->isCustomerPortalUser()
            && ! $request->routeIs(self::CUSTOMER_LOCKED_ROUTES_WHITELIST)
            && ($application->fact_find_locked
                || $application->users()
                    ->where('user_id', $user->id)
                    ->wherePivot('fact_find_enabled', false)
                    ->exists()
            );
    }
}
