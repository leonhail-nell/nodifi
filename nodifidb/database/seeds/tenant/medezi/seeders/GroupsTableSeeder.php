<?php

namespace Database\Seeds\Tenant\Medezi\Seeders;

use App\Models\Application\Organisation;
use Database\Seeds\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return [
            [
                // 'active_theme_id'    => 1, // don't seed active theme. We want the post-seeded user input value to persist
                'name'               => 'Medezi',
                'slug'               => 'medezi',
                'themes'             => [1, 2],
                'organisation_id'    => Organisation::slug('medezi'),
            ],
        ];
    }
}
