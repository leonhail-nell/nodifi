<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Http\Controllers\Auth\ProviderLoginController;
use Closure;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Contracts\Config\Repository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Stancl\Tenancy\Tenancy;
use Symfony\Component\HttpFoundation\Response;

class HandleEmbedding
{
    private const EMBED_KEY = 'embed';

    private const MYCRM_EMBED_VALUE = 'mycrm';

    private const SSO_PROVIDER = 'okta';

    public function __construct(
        private Tenancy $tenancy,
        private Repository $config,
        private Guard $auth,
        private Request $request,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        if ($this->isEmbeddedRequest() && $this->requiresSsoAuth()) {
            return redirect()
                ->setIntendedUrl($request->fullUrl())
                ->route('sso-login', [
                    'provider' => static::SSO_PROVIDER,
                ]);
        }

        return $next($request);
    }

    public function userIsNotAuthenticated(): bool
    {
        return $this->config->get('features.login_with_mycrm_session_flag.enabled')
            ? ! Session::get(ProviderLoginController::HAS_COMPLETED_OAUTH_FLAG, false)
            : ! $this->auth->check();
    }

    private function isEmbeddedRequest(): bool
    {
        return $this->request->query(static::EMBED_KEY) === static::MYCRM_EMBED_VALUE;
    }

    private function requiresSsoAuth(): bool
    {
        return $this->tenancy->initialized
            && $this->config->get('features.login_with_mycrm.enabled')
            && $this->userIsNotAuthenticated();
    }
}
