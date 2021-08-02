<?php

namespace Database\Seeds\Tenant\Nodifi\Seeders;

use Database\Seeds\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return array(
            [
                'active_theme_id'         => 1,
                'name'                    => 'Nodifi',
                'slug'                    => 'nodifi',
                'themes'                  => [1, 2, 3],
                'organisation_id'         => 1,
            ],
            [
                'active_theme_id'         => 2,
                'name'                    => 'Nodifi Test Group A',
                'slug'                    => 'nodifi-test-group-a',
                'themes'                  => [1, 2],
                'organisation_id'         => 2,
            ],
            [
                'active_theme_id'         => 3,
                'name'                    => 'Nodifi Test Group B',
                'slug'                    => 'nodifi-test-group-b',
                'themes'                  => [1, 3],
                'organisation_id'         => 3,
            ],
        );
    }
}
