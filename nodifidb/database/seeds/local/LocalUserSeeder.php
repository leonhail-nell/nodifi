<?php

use App\Role;
use Illuminate\Database\Seeder;
use App\User;
use Log;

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

		$users = [
			[
				'username' => 'user1',
				'role_id'  => '1', // admin
				'email'    => 'a@a.com',
				'password' => 'secret',
			],
			[
				'username' => 'user2',
				'email'    => 'b@b.com',
				'password' => 'password2',
			],
			[
				'username' => 'user3',
				'email'    => 'c@c.com',
				'password' => 'password3',
			],
			[
				'username' => 'user4',
				'role_id'  => '2', // tenant-manager
				'email'    => 'd@d.com',
				'password' => 'password4',
			],
		];

	    if (config('app.env') === "production") {

		    echo "\nError. AdminUserSeeder only runs on dev env (is for testing only)\n\n";

	    } else {

			foreach($users as $data)
			{
				$user = User::firstOrNew(
					['username' => $data['username']],
					[
						'email'             => $data['email'],
						'email_verified_at' => date('Y-m-d H:i:s'),
						'remember_token'    => 'yes',
						'password'          => bcrypt($data['password']),
						'organisation_id'   => 2, // dom't use nodifi org as per Dave
					]
				);
				
				$user->save();
				
				// Log::debug('user: '.print_r($user->toArray(), true));

				if (isset($data['role_id']))
				{
					$role = Role::find($data['role_id']);
					$user->roles()->save($role);
				}

				$user->save();
			}
	    }
    }
}