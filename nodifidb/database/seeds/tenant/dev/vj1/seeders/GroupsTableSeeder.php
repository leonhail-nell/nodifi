<?php

namespace Database\Seeds\Tenant\Dev\Vj1\Seeders;

use Database\Seeds\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return array(
            [
                'active_theme_id'         => 1,
                'name'                    => 'Test VJ Group',
                'slug'                    => 'test-vj-group',
                'themes'                  => [1],
            ],
        );
    }
}
