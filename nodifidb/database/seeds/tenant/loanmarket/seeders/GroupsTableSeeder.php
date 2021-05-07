<?php

namespace Database\Seeds\Tenant\Loanmarket\Seeders;

use Database\Seeds\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return array(
            [
                'active_theme_id'    => 1,
                'name'               => 'Loan Market',
                'slug'               => 'loanmarket',
                'themes'             => [1,2],
            ],
        );
    }
}
