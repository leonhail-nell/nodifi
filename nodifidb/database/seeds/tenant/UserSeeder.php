<?php

namespace Database\Seeds\Tenant;

use Illuminate\Database\Seeder;
use App\Http\Helpers\DataHelpers;

use App\Role;
use App\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->insert($this->data());
    }

    protected function data(): array
    {
        return array();
    }

    private function insert(array $userData): void
    {
		foreach($userData as $data)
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
