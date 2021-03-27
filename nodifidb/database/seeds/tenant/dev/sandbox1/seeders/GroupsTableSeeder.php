<?php

namespace Database\Seeds\Tenant\Dev\Sandbox1\Seeders;

use Database\Seeds\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return array(
            [
                'active_theme_id'         => 1,
                'name'                    => 'Sandbox Test Group A',
                'slug'                    => 'group-a',
                'themes'                  => [1],
            ]
        );
    }
}
