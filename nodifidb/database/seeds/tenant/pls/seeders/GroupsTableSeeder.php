<?php

namespace Database\Seeds\Tenant\Pls\Seeders;

use Database\Seeds\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return array(
            [
                'active_theme_id'         => 1,
                'name'                    => 'Positive Lending Solutions',
                'slug'                    => 'pls',
                'themes'                  => [1],
            ],
        );
    }
}
