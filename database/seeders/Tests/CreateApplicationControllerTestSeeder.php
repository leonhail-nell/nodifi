<?php

declare(strict_types=1);

namespace Database\Seeders\Tests;

use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CreateApplicationControllerTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): self
    {
        foreach ([
            ['type' => 'create.application.gam', 'groups' => [1], 'roles' => ['4-1'], 'settings' => []],
            ['type' => 'create.application.user', 'groups' => [], 'roles' => [], 'settings' => []],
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
