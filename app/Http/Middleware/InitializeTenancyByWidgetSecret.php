<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\Application\Group;
use App\Nodifi\Widget\Secrets;
use App\User;
use Closure;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Stancl\Tenancy\Contracts\TenantCouldNotBeIdentifiedException;
use Stancl\Tenancy\Tenancy;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

class InitializeTenancyByWidgetSecret
{
    public function __construct(
        private Tenancy $tenancy,
    ) {
    }

    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(
            filled($request->bearerToken()),
            Response::HTTP_UNAUTHORIZED,
            'Missing header.'
        );

        try {
            $secrets = Secrets::fromEncrypted($request->bearerToken());

            $this->tenancy->initialize($secrets->tenant());

            $this->userCanAccessGroup($secrets->user(), $secrets->group());

            Auth::login($secrets->user());

            App::bind(Secrets::class, fn () => $secrets);
        } catch (TenantCouldNotBeIdentifiedException|DecryptException $ex) {
            throw new HttpException(Response::HTTP_UNAUTHORIZED, 'Invalid secret.', $ex);
        }

        return $next($request);
    }

    private function userCanAccessGroup(User $user, Group $group): self
    {
        abort_if(
            (
                ! $user->hasPermission('create', 'applications', ['group', 'all']) &&
                empty($user->groups->firstWhere('id', $group->id))
            ),
            Response::HTTP_UNAUTHORIZED,
            'User group is not accessible by user.'
        );

        return $this;
    }
}
