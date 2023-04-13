<?php

namespace Database\Seeders\Tenant\Iselect;

use App\Models\Application\Organisation;
use Database\Seeders\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return [
            [
                'active_theme_id' => 1,
                'name' => 'iSelect',
                'slug' => 'iselect',
                'themes' => [1, 2],
                'organisation_id' => Organisation::slug('iselect'),
            ],
        ];
    }
}
