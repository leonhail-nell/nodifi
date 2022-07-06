<?php

namespace Database\Seeds\Tenant\Nodifi\Seeders;

use Database\Seeds\Tenant\PassportClientSeeder;

class ClientSeeder extends PassportClientSeeder
{
    protected function clients(): array
    {
        return [
            'motorscout',
            'cybercx-1',
            'cybercx-2',
            'dealercell',
            'gcfg', // Genesis Chain Financial Group
            [
                'name' => 'okta', // to test the okta integration from the anchor tenant (which uses nodifi tenant seeder)
                'personal_access_client' => 1
            ],
        ];
    }
}
