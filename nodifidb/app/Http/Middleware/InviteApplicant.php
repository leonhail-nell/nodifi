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
            $user_ids = explode(",",$request->query('invite'));
            $application = $request->route('record');
            $users = $application->users()->wherein('id',$user_ids)->get();
            
            foreach ($users as $user) {
                event(new Invited($user, $application));
            }
            
        }
        return $next($request);
    }
}
