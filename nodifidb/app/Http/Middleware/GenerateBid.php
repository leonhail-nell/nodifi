<?php

namespace App\Http\Middleware;

use Closure;

use App\Http\Controllers\BidPDFController;

class GenerateBid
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
        if($request->exists('generate-bid')){
            $application = $request->route('record');
            return BidPDFController::generatePDF($application);
        }
        return $next($request);
    }

}
