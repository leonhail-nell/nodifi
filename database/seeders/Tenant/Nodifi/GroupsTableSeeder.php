<?php

namespace Database\Seeders\Tenant\Nodifi;

use App\Models\Application\Organisation;
use Database\Seeders\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return [
            [
                'id' => 859553141868752896,
                'active_theme_id' => 1,
                'name' => 'Nodifi',
                'slug' => 'nodifi',
                'themes' => [1, 2, 3, 8],
                'organisation_id' => Organisation::slug('nodifi'),
            ],
            [
                'id' => 859553144968343552,
                'active_theme_id' => 2,
                'name' => 'Nodifi Test Group A',
                'slug' => 'nodifi-test-group-a',
                'themes' => [1, 2],
                'organisation_id' => Organisation::slug('nodifi-test-org-1'),
            ],
            [
                'id' => 859553146532818944,
                'active_theme_id' => 3,
                'name' => 'Nodifi Test Group B',
                'slug' => 'nodifi-test-group-b',
                'themes' => [1, 3],
                'organisation_id' => Organisation::slug('nodifi-test-org-2'),
            ],
            [
                'id' => 859553147900162048,
                'active_theme_id' => 1,
                'name' => 'Motorscout',
                'slug' => 'motorscout',
                'themes' => [1],
                'can_own_applications' => 1,
                'group_type' => 'Site',
            ],
            [
                'id' => 859553149309448192,
                'active_theme_id' => 1,
                'name' => 'CyberCX',
                'slug' => 'cybercx',
                'themes' => [1],
                'can_own_applications' => 1,
                'group_type' => 'Site',
            ],
            [
                'id' => 859553150735511552,
                'active_theme_id' => 1,
                'name' => 'Genesis Chain Financial Group Test',
                'slug' => 'gcfg-test',
                'themes' => [1],
                'can_own_applications' => 1,
                'group_type' => 'Site',
            ],
            [
                'id' => 859553216950988800,
                'active_theme_id' => 1,
                'name' => 'DealerCell',
                'slug' => 'dealercell',
                'themes' => [1],
                'can_own_applications' => 1,
                'group_type' => 'Site',
            ],
            [
                'id' => 859553218221862912,
                'active_theme_id' => 1,
                'name' => 'Nucleus',
                'slug' => 'nucleus',
                'themes' => [1],
                'can_own_applications' => 1,
                'group_type' => 'Site',
            ],
        ];
    }
}
