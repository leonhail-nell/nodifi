<?php

namespace Database\Seeders\Tenant\App;

use Database\Seeders\Tenant\PassportClientSeeder;

class ClientSeeder extends PassportClientSeeder
{
    protected function clients(): array
    {
        return [
            'loanmarket',
        ];
    }
}
