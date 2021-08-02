<?php

namespace Database\Seeds\Tenant;

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Database\Seeder;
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
			$this->addGroups($user, $data['groups'] ?? null, $data);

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

	private function addGroups($user, $groups, $data)
	{
		if (is_null($groups)) return;

		// * validate if group belongs to Org

		$org = Resources::getClass('organisations')::find($data['organisation_id']);

		foreach($groups as $group) {

			if ( is_null($org->groups->find($group)) ) {
				dd([
					"message" => "You cannot relate group to user who belongs to another organisation.",
					"data" => [
						"group"        => $group,
						"user"         => $data['username'],
						"organisation" => $data['organisation_id'],
					]
				]);
			}
		}

		$user->groups()->sync($groups);
	}

}
