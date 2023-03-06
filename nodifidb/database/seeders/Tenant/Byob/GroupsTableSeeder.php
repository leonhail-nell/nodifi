<?php

namespace Database\Seeders\Tenant\Byob;

use App\Models\Application\Organisation;
use Database\Seeders\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return [
            [
                'name' => 'BYOB',
                'slug' => 'byob',
                'themes' => [1, 2],
                'organisation_id' => Organisation::slug('byob'),
            ],
        ];
    }
}
