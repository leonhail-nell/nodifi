<?php

namespace Database\Seeders\Tenant\Dev\Rex;

use Database\Seeders\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return [
            [
                'active_theme_id' => 1,
                'name' => 'Test Rex Group',
                'slug' => 'test-rex-group',
                'themes' => [1],
            ],
        ];
    }
}
