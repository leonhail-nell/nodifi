<?php

namespace App\Http\Middleware;

use Closure;
use App\User;
use App\Models\Application\Application;
use App\Events\Application\Invited;

class InviteApplicant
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
        if($request->exists('invite')){

            $param = $request->query('invite');
            $application = $request->route('record');
            $user = User::where('email', $param['email'])->where('active', 1)->first();

            event(new Invited($user, $application, $param));
            
        }
        return $next($request);
    }
}
