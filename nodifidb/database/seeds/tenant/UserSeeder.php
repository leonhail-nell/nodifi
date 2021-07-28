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
					'active'			=> $data['active'],
					'organisation_id'   => $data['organisation_id'],
				]
			);

			$user->save();

			$this->addSetting($user, $data['user_settings'] ?? null);
			$this->addRole($user, $data['roles'] ?? null);
			$this->addGroups($user, $data['groups'] ?? null);

			// Log::debug('user: '.print_r($user->toArray(), true));
		}

    }

	private function addSetting($user, $setting)
	{
		if (is_null($setting)) return;

		$user->userSetting()->updateOrCreate(['settingable_id' => $user->id], $setting);
	}

	private function addRole($user, $roles)
	{
		if (is_null($roles)) return;

		$user->roles()->sync($roles);
	}

	private function addGroups($user, $groups)
	{
		if (is_null($groups)) return;

		$user->groups()->sync($groups);
	}

}
