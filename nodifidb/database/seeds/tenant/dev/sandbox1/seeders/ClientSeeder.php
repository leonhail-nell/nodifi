<?php

namespace Database\Seeds\Tenant\Dev\Sandbox1\Seeders;

use Database\Seeds\Tenant\PassportClientSeeder;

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
