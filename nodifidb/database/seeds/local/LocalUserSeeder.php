<?php

use App\Http\Helpers\JsonApi\Resources;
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
					'1-1', // admin
				],
				'email'    => 'a@a.com',
				'password' => 'secret',
			],
			[
				'username' => 'user2',
				'email'    => 'b@b.com',
				'roles'    => [
					'5-1', // registered
				],
				'groups' => [1],
				'password' => 'secret',
			],
			[
				'username' => 'user3',
				'email'    => 'c@c.com',
				'groups' => [1],
				'roles'    => [
					'5-1', // registered
				],
				'password' => 'secret',
			],
			[
				'username' => 'user4',
				'email'    => 'd@d.com',
				'groups' => [2],
				'roles'    => [
					'5-1', // registered
				],
				'password' => 'secret',
			],
			[
				'username' => 'user5',
				'email'    => 'e@e.com',
				'groups' => [2],
				'roles'    => [
					'5-1', // registered
				],
				'password' => 'secret',
			],
			[
				'username' => 'tenant_app_manager',
				'roles'    => [
					'2-1', // tenant-app-manager
				],
				'email'    => 'app_manager@tenant.com',
				'password' => 'secret',
			],
			[
				'username' => 'tenant_app_viewer',
				'roles'    => [
					'2-2', // tenant-app-viewer
				],
				'groups'   => [1],
				'email'    => 'app_viewer@tenant.com',
				'password' => 'secret',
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

				$groups = Resources::getClass('groups');

				if (isset($data['groups']))
				{
					foreach($data['groups'] as $group)
					{
						$group = $groups::find($group);

						if ($group->exists()) {
							$user->groups()->save($group);
						}
					}
				}
			}
	    }
    }
}