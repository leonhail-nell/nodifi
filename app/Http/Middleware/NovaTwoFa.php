<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Symfony\Component\HttpFoundation\Response;
use Visanduma\NovaTwoFactor\Http\Middleware\TwoFa;

class NovaTwoFa extends TwoFa
{
    public function handle($request, Closure $next): Response
    {
        if (tenancy()->initialized) {
            return $next($request);
        }

        return parent::handle($request, $next);

    }
}
