<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Http\Middleware;

use App\Enablement\DirectIntegrations\Contracts\LenderSpecifics;
use App\Enablement\DirectIntegrations\Support\SupportedDirectIntegration;
use App\Providers\DirectIntegrationsProvider;
use Closure;
use Illuminate\Container\Attributes\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class ResolveLenderSpecifics
{
    /**
     * @param  iterable<\App\Enablement\DirectIntegrations\Contracts\LenderSpecifics>  $lenderSpecifics
     */
    public function __construct(
        private SupportedDirectIntegration $supportedDirectIntegration,
        #[Tag(DirectIntegrationsProvider::LENDER_SPECIFICS_TAG)]
        private iterable $lenderSpecifics,
    ) {}

    /**
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(
        Request $request,
        Closure $next,
        string $param = '',
    ): Response {
        $lenderSpecific = collect($this->lenderSpecifics)
            ->filter->supports($this->supportedDirectIntegration)
            ->first();

        throw_if(
            condition: $param === 'required' && is_null($lenderSpecific),
            exception: ValidationException::withMessages([
                'application' => 'Application does not support lender-specific data.',
            ])
        );

        App::singleton(LenderSpecifics::class, fn () => $lenderSpecific);

        return $next($request);
    }
}
