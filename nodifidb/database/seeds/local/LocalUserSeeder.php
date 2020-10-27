<?php

use Illuminate\Database\Seeder;
use App\User;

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
		
		// admin user
		
        $username 	= "user1";
        $email 		= "a@a.com";
		$password 	= "secret";
		
		// non-admin users
		
		$username2  = "user2";
		$email2 	= "b@b.com";
		$password2	= "password2";

		$username3  = "user3";
		$email3 	= "c@c.com";
		$password3	= "password3";
		
		//

	    if (config('app.env') === "production") {

		    echo "\nError. AdminUserSeeder only runs on dev env (is for testing only)\n\n";

	    } else    {

	        $user = User::where('email', $email)->first();

	        if (!$user) {

					// admin user 
					
		            $user_admin = new User();
		            $user_admin->username   = $username;
					$user_admin->email      = $email;
					$user_admin->email_verified_at = date('Y-m-d H:i:s');
					$user_admin->remember_token = 'yes';
					$user_admin->password   = bcrypt($password);
					$user_admin->role_id = 1;
					$user_admin->organisation_id = 2; // dom't use nodifi org as per Dave
		            $user_admin->save();

		            echo "created new admin user\n";
					echo "username: ".$username."\n\n";
					echo "email: ".$email."\n\n";

					// non-admin user 
					
					$user2 = User::where('email', $email2)->first();

					if (!$user2) {

						$user_non_admin = new User();
						$user_non_admin->username   = $username2;
						$user_non_admin->email      = $email2;
						$user_non_admin->email_verified_at = date('Y-m-d H:i:s');
						$user_non_admin->remember_token = 'yes';
						$user_non_admin->password   = bcrypt($password2);
						//$user_non_admin->role_id = 2;
						$user_non_admin->organisation_id = 2; // dom't use nodifi org as per Dave
						$user_non_admin->save();

						echo "created new non-admin user\n";
						echo "username: ".$username2."\n\n";
						echo "email: ".$email2."\n\n";

					} else {

						echo "user with email '".$email2."' already exists\n";
					}
					
					// non-admin user 
					
					$user3 = User::where('email', $email3)->first();

					if (!$user3) {

						$user_non_admin = new User();
						$user_non_admin->username   = $username3;
						$user_non_admin->email      = $email3;
						$user_non_admin->email_verified_at = date('Y-m-d H:i:s');
						$user_non_admin->remember_token = 'yes';
						$user_non_admin->password   = bcrypt($$password3);
						//$user_non_admin->role_id = 2;
						$user_non_admin->organisation_id = 2; // dom't use nodifi org as per Dave
						$user_non_admin->save();

						echo "created new non-admin user\n";
						echo "username: ".$username3."\n\n";
						echo "email: ".$email3."\n\n";

					} else {

						echo "user with email '".$email3."' already exists\n";
					}

	        } else {

	            echo "user with email '".$email."' already exists\n";
	        }

	    }

    }
}