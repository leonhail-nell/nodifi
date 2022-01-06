<?php

namespace Database\Seeds\Tenant\Dev\Loanmarket1\Seeders;

use Database\Seeds\Tenant\PassportClientSeeder;

class ClientSeeder extends PassportClientSeeder
{
    protected function clients(): array
    {
        return [
            'loanmarket',
        ];
    }
}
