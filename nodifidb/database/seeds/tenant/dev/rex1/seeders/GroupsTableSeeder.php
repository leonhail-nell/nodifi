<?php

namespace Database\Seeds\Tenant\Dev\Rex1\Seeders;

use Database\Seeds\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return array(
            [
                'active_theme_id'         => 1,
                'name'                    => 'Test Rex Group',
                'slug'                    => 'test-rex-group',
                'themes'                  => [1],
            ],
        );
    }
}
