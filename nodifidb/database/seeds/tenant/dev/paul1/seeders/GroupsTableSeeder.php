<?php

namespace Database\Seeds\Tenant\Dev\Paul1\Seeders;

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
            [
                'active_theme_id'         => 2,
                'name'                    => 'Online Loans 2021',
                'slug'                    => 'ol-2021',
                'themes'                  => [2],
            ],
        );
    }
}
