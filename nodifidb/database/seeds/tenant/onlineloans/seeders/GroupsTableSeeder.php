<?php

namespace Database\Seeds\Tenant\Onlineloans\Seeders;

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
                'themes'             => [1,2,3],
            ],
            [
                'active_theme_id'    => 5,
                'name'               => 'Leads 2',
                'slug'               => 'leads-2',
                'themes'             => [1,2,3,4,5],
            ]
        );
    }
}
