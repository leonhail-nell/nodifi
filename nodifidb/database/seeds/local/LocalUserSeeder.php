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

        $username 	= "user1";
        $email 		= "a@a.com";
		$password 	= "secret";

		$username2  = "guestuser";
		$email2 	= "b@b.com";
		$password2	= "password";

	    if (config('app.env') === "production") {

		    echo "\nError. AdminUserSeeder only runs on dev env (is for testing only)\n\n";

	    } else    {

	        $user = User::where('email', $email)->first();

	        if (!$user) {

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
					echo "email: ".$email."\n\n";

					$user2 = User::where('email', $email2)->first();

					if (!$user2) {

						$guest_user = new User();
						$guest_user->username   = $username2;
						$guest_user->email      = $email2;
						$guest_user->email_verified_at = date('Y-m-d H:i:s');
						$guest_user->remember_token = 'yes';
						$guest_user->password   = bcrypt($password2);
						$guest_user->role_id = 2;
						$guest_user->organisation_id = 2; // dom't use nodifi org as per Dave
						$guest_user->save();

						echo "created new guest user\n";
						echo "email: ".$email2."\n\n";

					} else {

						echo "user with email '".$email2."' already exists\n";
					}

	        } else {

	            echo "user with email '".$email."' already exists\n";
	        }

	    }

    }
}