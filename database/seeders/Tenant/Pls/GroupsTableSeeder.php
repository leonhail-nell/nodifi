<?php

namespace Database\Seeders\Tenant\Pls;

use App\Models\Application\Organisation;
use Database\Seeders\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return [
            [
                'active_theme_id' => 1,
                'name' => 'Leads',
                'slug' => 'leads',
                'themes' => [1],
                'organisation_id' => Organisation::slug('pls'),
            ],
        ];
    }
}
