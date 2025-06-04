<?php

declare(strict_types=1);

namespace App\BankStatements\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

class BankStatementsBasicAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        throw_unless(
            $request->getUser() === config('services.bank_statements.auth.username')
            && $request->getPassword() === config('services.bank_statements.auth.password'),
            new UnauthorizedHttpException('Basic', 'Invalid Credentials'),
        );

        return $next($request);
    }
}
