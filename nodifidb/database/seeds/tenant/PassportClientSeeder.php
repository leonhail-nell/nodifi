<?php

namespace Database\Seeds\Tenant;

use Illuminate\Database\Seeder;
use Laravel\Passport\ClientRepository;
use Laravel\Passport\Passport;

abstract class PassportClientSeeder extends Seeder
{
    // there can ONLY be ONE password grant client
    const PASSWORD_GRANT_CLIENT = 'app';

    protected $redirect = 'http://localhost';

    public function run()
    {
        $clientRepository = new ClientRepository();

        $clients = array_merge([self::PASSWORD_GRANT_CLIENT], $this->clients());

        foreach($clients as $name)
        {
            if (Passport::client()->where('name', $name)->exists()) continue;

            if ($name == self::PASSWORD_GRANT_CLIENT) {
                $clientRepository->createPasswordGrantClient(null, $name, $this->redirect);
            }
            else {
                $clientRepository->createPersonalAccessClient(null, $name, $this->redirect);
            }
        }
    }

    // Data that will feed CLIENTS
    protected abstract function clients(): Array;
}
