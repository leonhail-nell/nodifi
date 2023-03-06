<?php

namespace Database\Seeders\Tests;

use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Laravel\Passport\ClientRepository;
use Laravel\Passport\Passport;

class LocalTenantSetupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->createClientAndSecret();
        $this->createAdminUser();
    }

    private function createClientAndSecret()
    {
        $clientRepository = new ClientRepository();

        if (Passport::client()->where('name', 'admin')->exists()) {
            return;
        }

        $clientRepository->createPasswordGrantClient(null, 'admin', 'http://localhost');
    }

    private function createAdminUser()
    {
        $user = User::updateOrCreate([
            'username' => 'admin',
            'password' => Hash::make('secret'),
            'email' => 'your-email@domain.com',
            'active' => 1,
        ]);

        $user->roles()->sync(['1-1', '5-1']);
        $user->userSetting()->updateOrCreate([
            'bid' => 0,
            'b2b' => 1,
        ]);
    }
}
