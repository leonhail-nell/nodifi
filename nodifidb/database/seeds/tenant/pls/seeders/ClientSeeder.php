<?php

namespace Database\Seeds\Tenant\Pls\Seeders;

use Database\Seeds\Tenant\PassportClientSeeder;

class ClientSeeder extends PassportClientSeeder
{
    protected function clients(): array
    {
        return [
            'positivelendingsolutions-com-au',
        ];
    }
}
