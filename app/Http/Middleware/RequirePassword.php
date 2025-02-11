<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class RequirePassword
{
    public function handle(Request $request, Closure $next): \Symfony\Component\HttpFoundation\Response
    {
        abort_if(
            blank($request->input('password')),
            Response::HTTP_LOCKED,
            'Password confirmation required.'
        );

        if (! Auth::guard('web')->attempt([
            'email' => $request->user()->email,
            'password' => $request->input('password'),
        ])) {
            throw ValidationException::withMessages([
                'password' => [__('auth.password')],
            ]);
        }

        return $next($request);
    }
}
