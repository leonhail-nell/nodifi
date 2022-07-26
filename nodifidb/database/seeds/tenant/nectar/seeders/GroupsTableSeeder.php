<?php

namespace Database\Seeds\Tenant\Nectar\Seeders;

use App\Models\Application\Organisation;
use Database\Seeds\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return [
            [
                // 'active_theme_id'    => 1, // don't seed active theme. We want the post-seeded user input value to persist
                'name'               => 'Nectar',
                'slug'               => 'nectar',
                'themes'             => [1, 2, 3],
                'organisation_id'    => Organisation::slug('nectar'),
                'can_own_applications' => 1,
            ],
        ];
    }
}
