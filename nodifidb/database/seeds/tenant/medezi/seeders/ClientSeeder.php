<?php

namespace Database\Seeds\Tenant\Medezi\Seeders;

use Database\Seeds\Tenant\PassportClientSeeder;

class ClientSeeder extends PassportClientSeeder
{
    protected function clients(): array
    {
        return [
            // add new clients (string) e.g. 'client29', 'client007'
            'medezi',
        ];
    }
}
