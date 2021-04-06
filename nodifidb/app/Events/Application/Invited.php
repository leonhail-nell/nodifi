<?php

namespace App\Events\Application;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\User;
use DB;
use App\Http\Helpers\DataHelpers;

class Invited
{
    public $user, $application, $url;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($user, $application, $param = null)
    {
        $creator = $application->creator;

        if (!empty($user)) {

            $app_user = $application->users()->find($user->id);
            if (empty($app_user))
                $application->users()->save($user);

        } else {
			
            $user = new User;
            $user->username = $this->createUsername($param);
            $user->email = $param['email'];
            $user->organisation()->associate($creator->organisation);
            $user->active = 1;
            $user->save();
            
            $application->users()->save($user);
        }

        $this->application = $application;
        $this->user = $user;
        $this->url = $param['url'] ?? null;

        Log::info('EVENT applicant invited to edit', ['application' => $application, 'user' => $user, 'param' => $param]);

    }
    
    private function createUsername($param) {
	    
		$username = DataHelpers::readableRandomString(); // default to random string...
			
		if (isset($param['first-name']) && isset($param['last-name'])) {
			$username = $param['first-name'].".".$param['last-name']; // ... but use names when available
		} 
		
		// add the auto increment id to ensure uniqueness (the user should be inserted directly after this to ensure the increment doesnt shift).
		
		$statement = DB::select("SHOW TABLE STATUS LIKE 'users'");
		$nextId = $statement[0]->Auto_increment;
			
		$username .= ".".$nextId; 
		
		return $username;
    }

}
