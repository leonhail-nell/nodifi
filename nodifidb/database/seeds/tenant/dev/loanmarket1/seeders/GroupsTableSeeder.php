<?php

namespace Database\Seeds\Tenant\Dev\Loanmarket1\Seeders;

use Database\Seeds\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return array(
            [
                'active_theme_id'         => 1,
                'name'                    => 'Loan Market Test Group A',
                'slug'                    => 'group-a',
                'themes'                  => [1, 2],
            ],
            [
                'active_theme_id'         => 2,
                'name'                    => 'Loan Market Test Group B',
                'slug'                    => 'group-b',
                'themes'                  => [1, 2],
            ]
        );
    }
}
