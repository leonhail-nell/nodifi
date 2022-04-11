<?php

namespace Database\Seeds\Tenant;

use App\User;
use Illuminate\Database\Seeder;
use App\Models\Application\Group;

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
        return [];
    }
    /**
     *
     * getIdsForGroupDependencies
     *
     * returns an assosiative array of slugs and ids, e.g.
     * [
     *      ["group-a"] => 12,
     *      ["group-b"] => 145,
     *      ["group-c"] => 22,
     * ],
     * matching the slugs passed in 'slugs' argument array e.g.
     *
     * ["group-a","group-b","group-c"]
     *
     * if groups are not found for all slugs, it will dump an error message
     *
     */
    protected function getIdsForGroupDependencies(array $slugs): array
    {
        $groupIds = [];

        foreach ($slugs as $slug) {
            $groupId = Group::where('slug', $slug)->pluck('id')->first();

            if (is_null($groupId)) {
                throw new \ErrorException("Error. Group dependency '$slug' not found");
            }

            $groupIds[$slug] = $groupId;
        }
        
        return $groupIds;
    }

    private function insert(array $userData): void
    {
        foreach ($userData as $data) {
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
            $this->addGroups($user, $data['groups'] ?? null, $data);

            // Log::debug('user: '.print_r($user->toArray(), true));
        }
    }

    private function addSetting($user, $setting)
    {
        $userSetting = $user->userSetting();

        if (is_null($setting)) {
            $userSetting->delete();
        } else {
            $userSetting->updateOrCreate(['settingable_id' => $user->id], $setting);
        }
    }

    private function addRoles($user, $roles)
    {
        $user->roles()->sync($roles);
    }

    private function addGroups($user, $groups, $data)
    {
        if (is_null($groups)) {
            $user->groups()->sync([]);

            return;
        }

        $user->groups()->sync($groups);
    }
}
