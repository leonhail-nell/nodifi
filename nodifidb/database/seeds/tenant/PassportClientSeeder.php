<?php

namespace Database\Seeds\Tenant;

use App\User;
use Illuminate\Database\Seeder;
use Laravel\Passport\ClientRepository;
use Laravel\Passport\Passport;

// hello1

abstract class PassportClientSeeder extends Seeder
{
    const DEFAULT_PASSWORD_GRANT_CLIENTS = [
        'nodifi-data',
        'nodifi-cloud',
        'workato',
        'jitterbit',
        'salesforce',
        'process-pga-shared-com-au',
        'postman',
    ];

    protected $redirect = 'http://localhost';

    public function run()
    {
        $clientRepository = new ClientRepository();

        $clients = array_merge(self::DEFAULT_PASSWORD_GRANT_CLIENTS, $this->clients());

        foreach ($clients as $name) {

            $name = is_array($name) ? $name['name'] : $name;

            if (Passport::client()->where('name', $name)->exists()) {
                continue;
            }

            if (isset($name['personal_access_client']) && $name['personal_access_client']) {
                $clientRepository->createPersonalAccessClient(null, $name, $this->redirect);
            }else{
                $clientRepository->createPasswordGrantClient(null, $name, $this->redirect);
            }

        }
    }

    // Data that will feed CLIENTS
    abstract protected function clients(): array;
}
