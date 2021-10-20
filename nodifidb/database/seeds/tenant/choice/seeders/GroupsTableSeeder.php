<?php

namespace Database\Seeds\Tenant\Choice\Seeders;

use App\Models\Application\Organisation;
use Database\Seeds\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return array(
            [
                // 'active_theme_id'    => 1, // don't seed active theme. We want the post-seeded user input value to persist
                'name'               => 'Choice',
                'slug'               => 'choice',
                'themes'             => [1,2,3],
                'organisation_id'    => Organisation::slug('choice'),
            ],
        );
    }
}
