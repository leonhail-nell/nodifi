<?php

namespace Database\Seeders\Tenant\Byob;

use Database\Seeders\Tenant\PassportClientSeeder;

class ClientSeeder extends PassportClientSeeder
{
    protected function clients(): array
    {
        return [
            // add new clients (string) e.g. 'client29', 'client007'
            'loanmarket',
        ];
    }
}
