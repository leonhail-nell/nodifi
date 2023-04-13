<?php

namespace Database\Seeders\Tenant\Pls;

use Database\Seeders\Tenant\PassportClientSeeder;

class ClientSeeder extends PassportClientSeeder
{
    protected function clients(): array
    {
        return [
            'positivelendingsolutions-com-au',
        ];
    }
}
