<?php

namespace Database\Seeders\Tenant\Dev\Iselect;

use Database\Seeders\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return [
            [
                'active_theme_id' => 1,
                'name' => 'iSelect Test Group A',
                'slug' => 'group-a',
                'themes' => [1, 2],
            ],
            [
                'active_theme_id' => 2,
                'name' => 'iSelect Test Group B',
                'slug' => 'group-b',
                'themes' => [1, 2],
            ],
        ];
    }
}
