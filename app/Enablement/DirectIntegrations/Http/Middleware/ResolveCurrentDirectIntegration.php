<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Http\Middleware;

use App\Enablement\DirectIntegrations\Actions\ResolveSupportedDirectIntegrations;
use App\Enablement\DirectIntegrations\Support\SupportedDirectIntegration;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class ResolveCurrentDirectIntegration
{
    public function __construct(
        private ResolveSupportedDirectIntegrations $resolveSupportedDirectIntegrations,
    ) {}

    /**
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $integration = collect($this->resolveSupportedDirectIntegrations->__invoke())
            ->filter->isSupportedBy($request->application)
            ->first();

        throw_if(
            condition: is_null($integration),
            exception: ValidationException::withMessages([
                'application' => 'Application does not support direct integrations.',
            ])
        );

        App::singleton(SupportedDirectIntegration::class, fn () => $integration);

        return $next($request);
    }
}
