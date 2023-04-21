<?php

namespace App\Actions\Fortify;

use App\Http\Middleware\Concerns\HandlesTokenRedirects;
use Inertia\Inertia;
use Laravel\Fortify\Actions\PrepareAuthenticatedSession;

class PrepareTokenOrAuthenticatedSession extends PrepareAuthenticatedSession
{
    use HandlesTokenRedirects;

    public function handle($request, $next)
    {
        if ($this->canRedirectWithToken($request)) {
            return Inertia::location($this->buildRedirectUrl(
                $request,
                $request->user()->createToken(''),
            ));
        }

        return parent::handle($request, $next);
    }
}
