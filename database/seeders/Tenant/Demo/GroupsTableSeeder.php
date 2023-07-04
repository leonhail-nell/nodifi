<?php

namespace Database\Seeders\Tenant\Demo;

use App\Models\Application\Organisation;
use Database\Seeders\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return [
            [
                'active_theme_id' => 1,
                'name' => 'Demo 1',
                'slug' => 'demo-1',
                'themes' => [1],
                'organisation_id' => Organisation::slug('demo'),
            ],
            [
                'active_theme_id' => 1,
                'name' => 'Demo 2',
                'slug' => 'demo-2',
                'themes' => [1],
                'organisation_id' => Organisation::slug('demo'),
            ],
            [
                'active_theme_id' => 1,
                'name' => 'Demo 3',
                'slug' => 'demo-3',
                'themes' => [1],
                'organisation_id' => Organisation::slug('demo'),
            ],
        ];
    }
}
