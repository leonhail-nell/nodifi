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
				]
			);

			$user->save();

			$this->addSetting($user, $data['user_settings'] ?? null);
			$this->addRoles($user, $data['roles'] ?? []);
			$this->addOrg($user, $data['organisation_id'] ?? null);
			$this->addGroups($user, $data['groups'] ?? null, $data);

			// Log::debug('user: '.print_r($user->toArray(), true));
		}

    }

	private function addSetting($user, $setting) {

		$userSetting = $user->userSetting();

		if (is_null($setting)) {
			$userSetting->delete();
		}
		else {
			$userSetting->updateOrCreate(['settingable_id' => $user->id], $setting);
		}
	}

	private function addRoles($user, $roles) {
		$user->roles()->sync($roles);
	}

	private function addOrg($user, $org) {

		if ( $org && $this->isB2C($user) ) {
			dd([ "message" => "Cannot add org to B2C user", "email" => $user->email ]);
		}

		$org = Resources::getClass('organisations')::find($org);
		$user->organisation()->associate($org)->save();
	}

	private function addGroups($user, $groups, $data) {

		if ( $groups && $this->isB2C($user) ) {
			dd([ "message" => "Cannot add group(s) to B2C user", "email" => $user->email ]);
		}

		if ( is_null($groups) ) {
			$user->groups()->sync([]); return;
		}

		// * validate if group belongs to Org

		$org = Resources::getClass('organisations')::find($data['organisation_id'] ?? null);

		if ( is_null($org) ) return;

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

	private function isB2C($user) {
		return $user->userSetting->b2b === 0;
	}
}
