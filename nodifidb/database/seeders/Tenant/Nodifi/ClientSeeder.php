<?php

namespace Database\Seeders\Tenant\Nodifi;

use Database\Seeders\Tenant\PassportClientSeeder;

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
        ];
    }
}
