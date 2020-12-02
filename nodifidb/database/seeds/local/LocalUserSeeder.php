<?php

use App\Role;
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

		$users = [
			[
				'username' => 'user1',
				'roles'    => [
					'1', // admin
				],
				'email'    => 'a@a.com',
				'password' => 'secret',
			],
			[
				'username' => 'user2',
				'email'    => 'b@b.com',
				'roles'    => [
					'4', // registered
				],
				'password' => 'password2',
			],
			[
				'username' => 'user3',
				'email'    => 'c@c.com',
				'roles'    => [
					'4', // registered
				],
				'password' => 'password3',
			],
			[
				'username' => 'tenant_app_manager',
				'roles'    => [
					'2', // tenant-app-manager
				],
				'email'    => 'app_manager@tenant.com',
				'password' => 'password4',
			],
			[
				'username' => 'tenant_app_viewer',
				'roles'    => [
					'3', // tenant-app-viewer
				],
				'email'    => 'app_viewer@tenant.com',
				'password' => 'password5',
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

				foreach($data['roles'] as $roleId) {
					$role = Role::find($roleId);
					$user->roles()->save($role);
				}
			}
	    }
    }
}