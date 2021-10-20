<?php

namespace Database\Seeds\Tenant\Money3\Seeders;

use App\Models\Application\Organisation;
use Database\Seeds\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return array(
            [
                'active_theme_id'    => 1,
                'name'               => 'Money3',
                'slug'               => 'money3',
                'themes'             => [1,2],
                'organisation_id'    => Organisation::slug('money3'),
            ],
        );
    }
}
