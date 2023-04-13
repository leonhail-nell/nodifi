<?php

namespace Database\Seeders\Tenant\Dev\Vj;

use Database\Seeders\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return [
            [
                'active_theme_id' => 1,
                'name' => 'Test VJ Group',
                'slug' => 'test-vj-group',
                'themes' => [1],
            ],
        ];
    }
}
