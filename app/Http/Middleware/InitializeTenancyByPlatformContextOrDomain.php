<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Tenant;
use Illuminate\Container\Attributes\Config;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Context;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Resolvers\DomainTenantResolver;
use Stancl\Tenancy\Tenancy;

class InitializeTenancyByPlatformContextOrDomain extends InitializeTenancyByDomain
{
    /** @var \Stancl\Tenancy\Tenancy */
    protected $tenancy;

    /** @var \Stancl\Tenancy\Resolvers\DomainTenantResolver */
    protected $resolver;

    public function __construct(
        Tenancy $tenancy,
        DomainTenantResolver $resolver,
        #[Config('app.app_tenant_id')] private string $appTenantId,
    ) {
        parent::__construct($tenancy, $resolver);
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, $next)
    {
        if (Context::has('platform')) {
            $this->tenancy->initialize(Tenant::findOrFail($this->appTenantId));
        } else {
            return parent::handle($request, $next);
        }

        return $next($request);
    }
}
