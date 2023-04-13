<?php

namespace Database\Seeders\Tenant\Dev\Sandbox;

use App\Models\Application\Organisation;
use Database\Seeders\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return [
            [
                'active_theme_id' => 1,
                'name' => 'Sandbox Test Group A',
                'slug' => 'group-a',
                'themes' => [1],
                'organisation_id' => Organisation::slug('sandbox1'),
            ],
        ];
    }
}
