<?php

namespace Database\Seeds\Tenant\Iselect\Seeders;

use Database\Seeds\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return array(
            [
                'active_theme_id'    => 1,
                'name'               => 'iSelect',
                'slug'               => 'iselect',
                'themes'             => [1,2],
                'organisation_id'    => 1,
            ],
        );
    }
}
