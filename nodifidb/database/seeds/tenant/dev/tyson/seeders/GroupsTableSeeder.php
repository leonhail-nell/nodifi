<?php

namespace Database\Seeds\Tenant\Dev\Tyson\Seeders;

use Database\Seeds\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return array(
            [
                'active_theme_id'         => 1,
                'name'                    => 'Tyson',
                'slug'                    => 'tyson',
                'themes'                  => [1],
            ],
        );
    }
}
