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
            $query = $request->query('invite');
            $application = $request->route('record');
            $user = User::where('email',$query['email'])->where('active', 1)->first();
            
            if(!empty($user)){
                $app_user = $application->users()->find($user->id);
                if(empty($app_user))
                    $application->users()->save($user);
            } else {
                $organisation = $application->creator()->first()->organisation()->first();
                
                $user = new User;
                $user->username = $query['email'];
                $user->email = $query['email'];
                $user->organisation()->associate($organisation);
                $user->active = 1;
                $user->save();
                
                $application->users()->save($user);
            }
            
            event(new Invited($user, $application));
            
            // foreach ($users as $user) {
            //     event(new Invited($user, $application));
            // }
            
        }
        return $next($request);
    }
}
