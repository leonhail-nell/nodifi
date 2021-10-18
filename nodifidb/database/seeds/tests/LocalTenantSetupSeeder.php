<?php

use App\User;
use Illuminate\Database\Seeder;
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

        if (Passport::client()->where('name', 'admin')->exists()) return;

        $clientRepository->createPasswordGrantClient(null, 'admin', $this->redirect);
    }

    private function createAdminUser()
    {
        $user = User::createOrUpdate([
            'username' => 'admin',
            'password' => 'secret',
            'active' => 1
        ]);

        $user->roles()->sync(['1-1', '5-1']);
        $user->userSetting()->createOrUpdate([
            'bid'         => 0,
            'b2b'         => 1,
        ]);
    }
}
