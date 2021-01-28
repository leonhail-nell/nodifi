<?php

namespace Database\Seeds\Tenant\Dev\Iselect1\Seeders;

use App\Role;
use Illuminate\Database\Seeder;
use App\User;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

		$users = [
			[
				'username' => 'iselect1.user1',
				//'role_id'  => '', // roles are on another branch (not yet merged to master)
				'email'    => 'nodifi.iselect1.user1@iselect.com.au',
				'password' => 'KAxMYb21',
			],
		];

	    if (config('app.env') === "production") {

		    echo "\nError. Iselect1 UsersTableSeeder only runs on dev env (is for testing only)\n\n";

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
