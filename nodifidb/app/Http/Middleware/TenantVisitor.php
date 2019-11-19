<?php

namespace App\Http\Middleware;

use App\Models\Main\Domain;
use Closure;

class TenantVisitor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
//        $visitor_domain = explode('//',$request->fullUrl())[1];
//        $isTenant = Domain::where('domain', $visitor_domain)->first();
//
//        if($isTenant) {
//            return redirect('/no-tenant-page');
//        }

        return $next($request);
    }
}
