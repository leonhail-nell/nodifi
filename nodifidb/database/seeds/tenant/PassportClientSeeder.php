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

    protected ClientRepository $clientRepository;

    public function __construct(ClientRepository $clientRepository)
    {
        $this->clientRepository = $clientRepository;
    }

    public function run()
    {
        $clientRepository = new ClientRepository();

        $clients = array_merge(self::DEFAULT_PASSWORD_GRANT_CLIENTS, $this->clients());

        foreach ($clients as $name) {

            $personalAccess = false;

            if (is_array($name)) {

                $personalAccess = ($name['personal_access_client'] ?? 0) == 1;
                if ( !array_key_exists('name', $name) ) dd('Error. Unable to run the ClientSeeder. Attribute name is required.');
                $name = $name['name'];
            }

            if (Passport::client()->where('name', $name)->exists()) {
                continue;
            }

            if ($personalAccess) {
                $clientRepository->createPersonalAccessClient(null, $name, $this->redirect);
            }else{
                $clientRepository->createPasswordGrantClient(null, $name, $this->redirect);
            }

        }
    }

    // Data that will feed CLIENTS
    abstract protected function clients(): array;

    private function createPasswordGrantClients()
    {
        foreach ($this->getClients() as $name) {
            if (Passport::client()->where('name', $name)->exists()) {
                continue;
            }

            $this->clientRepository->createPasswordGrantClient(null, $name, $this->redirect);
        }
    }

    private function createPersonalAccessClients()
    {
        foreach ($this->getClients() as $name) {
            $name = "{$name}-pat";

            if (Passport::client()->where('name', $name)->exists()) {
                continue;
            }

            $this->clientRepository->createPersonalAccessClient(null, $name, $this->redirect);
        }
    }

    private function getClients(): array
    {
        return array_merge(self::DEFAULT_PASSWORD_GRANT_CLIENTS, $this->clients());
    }
}
