<?php

namespace Database\Seeds\Tenant\Loanmarket\Seeders;

use App\Models\Application\Organisation;
use Database\Seeds\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return [
            [
                // 'active_theme_id'    => 1, // don't seed active theme. We want the post-seeded user input value to persist
                'name'               => 'Loan Market',
                'slug'               => 'loanmarket',
                'themes'             => [1, 2, 3],
                'organisation_id'    => Organisation::slug('loanmarket'),
            ],
            [
                'name'                    => 'Nodifi',
                'slug'                    => 'nodifi',
                'themes'                  => [1, 2, 3],
            ],
            [
                'active_theme_id'         => 1,
                'name'                    => 'Nucleus',
                'slug'                    => 'nucleus',
                'themes'                  => [1],
                'can_own_applications'    => 1,
                'group_type'              => 'Site',
            ],
        ];
    }
}
