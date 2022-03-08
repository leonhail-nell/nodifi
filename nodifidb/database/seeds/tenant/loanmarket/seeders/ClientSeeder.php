<?php

namespace Database\Seeds\Tenant\Loanmarket\Seeders;

use Database\Seeds\Tenant\PassportClientSeeder;

class ClientSeeder extends PassportClientSeeder
{
    protected function clients(): array
    {
        return [
            // add new clients (string) e.g. 'client29', 'client007'
            'loanmarket',
            [
                'name' => 'okta', 
                'personal_access_client' => 1
            ]
        ];
    }
}
