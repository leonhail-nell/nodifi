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
        ];
    }
}
