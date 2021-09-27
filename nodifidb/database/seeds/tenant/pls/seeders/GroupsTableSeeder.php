<?php

namespace Database\Seeds\Tenant\Pls\Seeders;

use App\Models\Application\Organisation;
use Database\Seeds\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return array(
            [
                'active_theme_id'    => 1,
                'name'               => 'Leads',
                'slug'               => 'leads',
                'themes'             => [1],
                'organisation_id'    => Organisation::slug('pls'),
            ],
        );
    }
}
