<?php

use Illuminate\Database\Seeder;
use App\Models\Application\User;

class LocalUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
		
		// run for tenant like this:
		
		// php artisan tenants:seed --class=LocalUserSeeder --tenants={tenant guid}
    		
        $username 	= "user1";
        $email 		= "a@a.com";
        $password 	= "secret";
	    
	    if (config('app.env') != "local") {
		    
		    echo "\nError. AdminUserSeeder only runs on local env (is for testing only)\n\n";
		    
	    } else    {
	        
	        $user = User::where('email', $email)->first();
	        
	        if (!$user) {
	
		            $user_admin = new User();
		            $user_admin->username   = $username;
		            $user_admin->email      = $email;
		            $user_admin->password   = bcrypt($password);
		            $user_admin->save();
	            
		            echo "created new user\n";
		            echo "email: ".$email."\n\n";
	
	        } else {
		        
	            echo "user with email '".$email."' already exists\n";
	        }
		    
	    }
	    
    }
}
