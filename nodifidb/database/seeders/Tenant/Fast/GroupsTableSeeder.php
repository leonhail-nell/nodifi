<?php

namespace Database\Seeders\Tenant\Fast;

use App\Models\Application\Organisation;
use Database\Seeders\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return [
            [
                // 'active_theme_id'    => 1, // don't seed active theme. We want the post-seeded user input value to persist
                'name' => 'Fast',
                'slug' => 'fast',
                'themes' => [1, 2, 3],
                'organisation_id' => Organisation::slug('fast'),
            ],
        ];
    }
}
