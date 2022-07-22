<?php

namespace Database\Seeds\Tenant\Nodifi\Seeders;

use App\Models\Application\Organisation;
use Database\Seeds\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return [
            [
                'active_theme_id'         => 1,
                'name'                    => 'Nodifi',
                'slug'                    => 'nodifi',
                'themes'                  => [1, 2, 3],
                'organisation_id'         => Organisation::slug('nodifi'),
            ],
            [
                'active_theme_id'         => 2,
                'name'                    => 'Nodifi Test Group A',
                'slug'                    => 'nodifi-test-group-a',
                'themes'                  => [1, 2],
                'organisation_id'         => Organisation::slug('nodifi-test-org-1'),
            ],
            [
                'active_theme_id'         => 3,
                'name'                    => 'Nodifi Test Group B',
                'slug'                    => 'nodifi-test-group-b',
                'themes'                  => [1, 3],
                'organisation_id'         => Organisation::slug('nodifi-test-org-2'),
            ],
            [
                'active_theme_id'         => 1,
                'name'                    => 'Motorscout',
                'slug'                    => 'motorscout',
                'themes'                  => [1],
                'can_own_applications'    => 1,
                'group_type'              => 'Site',
            ],
            [
                'active_theme_id'         => 1,
                'name'                    => 'CyberCX',
                'slug'                    => 'cybercx',
                'themes'                  => [1],
                'can_own_applications'    => 1,
                'group_type'              => 'Site',
            ],
            [
                'active_theme_id'         => 1,
                'name'                    => 'Genesis Chain Financial Group Test',
                'slug'                    => 'gcfg-test',
                'themes'                  => [1],
                'can_own_applications'    => 1,
                'group_type'              => 'Site',
            ],
            [
                'active_theme_id'         => 1,
                'name'                    => 'DealerCell',
                'slug'                    => 'dealercell',
                'themes'                  => [1],
                'can_own_applications'    => 1,
                'group_type'              => 'Site',
            ],
            [
                'active_theme_id'         => 1,
                'name'                    => 'Nucleus',
                'slug'                    => 'nucleus',
                'themes'                  => [1],
                'can_own_applications'    => 1,
                'group_type'              => 'Site',
            ]
        ];
    }
}
