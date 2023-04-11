<?php

namespace Database\Seeders\Tenant\Byob;

use App\Models\Application\Organisation;
use Database\Seeders\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return [
            [
                'name' => 'BYOB',
                'slug' => 'byob',
                'themes' => [1, 2],
                'organisation_id' => Organisation::slug('byob'),
            ],
            [
                'name' => 'Nodifi',
                'slug' => 'nodifi',
                'themes' => [1, 2, 3, 7],
            ],
            [
                'active_theme_id' => 1,
                'name' => 'Nucleus',
                'slug' => 'nucleus',
                'themes' => [1],
                'can_own_applications' => 1,
                'group_type' => 'Site',
            ],
        ];
    }
}
