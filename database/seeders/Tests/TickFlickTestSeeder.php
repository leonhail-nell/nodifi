<?php

namespace Database\Seeders\Tests;

use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TickFlickTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): self
    {
        foreach ([
            [
                'type' => 'tickflick-1',
                'groups' => [1],
                'roles' => [],
                'settings' => [
                    'can_select_app_owner_own' => 0,
                    'can_select_app_owner_others' => 0,
                    'can_select_tnf' => 1,
                ],
            ],
            [
                'type' => 'tickflick-2',
                'groups' => [1],
                'roles' => [],
                'settings' => [
                    'can_select_app_owner_own' => 1,
                    'can_select_app_owner_others' => 0,
                    'can_select_tnf' => 1,
                    'introducer' => 1,
                ],
            ],
            [
                'type' => 'tickflick-3',
                'groups' => [1],
                'roles' => ['1-1'],
                'settings' => [
                    'can_select_app_owner_own' => 0,
                    'can_select_app_owner_others' => 1,
                    'can_select_tnf' => 1,
                    'introducer_support' => 1,
                ],
            ],
            [
                'type' => 'tickflick-4',
                'groups' => [],
                'roles' => [],
                'settings' => [
                    'can_select_app_owner_own' => 0,
                    'can_select_app_owner_others' => 0,
                    'can_select_tnf' => 1,
                ],
            ],
            [
                'type' => 'tickflick-5',
                'groups' => [1],
                'roles' => [],
                'settings' => [
                    'can_select_app_owner_own' => 0,
                    'can_select_app_owner_others' => 0,
                    'can_select_tnf' => 0,
                ],
            ],
        ] as $configuration) {
            $user = User::firstOrCreate([
                'active' => true,
                'username' => "testing.{$configuration['type']}",
                'email' => "testing.{$configuration['type']}@nodifi.com.au",
            ], [
                'password' => Hash::make('secret'),
            ]);

            $user->roles()->sync($configuration['roles']);
            $user->groups()->sync($configuration['groups']);
            $user->userSetting()->firstOrCreate($configuration['settings']);
        }

        return $this;
    }
}
