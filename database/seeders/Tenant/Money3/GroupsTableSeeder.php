<?php

namespace Database\Seeders\Tenant\Money3;

use App\Models\Application\Organisation;
use Database\Seeders\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return [
            [
                'active_theme_id' => 1,
                'name' => 'Money3',
                'slug' => 'money3',
                'themes' => [1, 2],
                'organisation_id' => Organisation::slug('money3'),
            ],
        ];
    }
}
