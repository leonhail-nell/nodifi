<?php

namespace Database\Seeders\Tenant\Dev\Sandbox;

use Database\Seeders\Tenant\PassportClientSeeder;

class ClientSeeder extends PassportClientSeeder
{
    protected function clients(): array
    {
        return [
            'jitterbit',
            'autocx',
            'gforces',
            'finweb',
            'motorscout',
            'acacia',
        ];
    }
}
