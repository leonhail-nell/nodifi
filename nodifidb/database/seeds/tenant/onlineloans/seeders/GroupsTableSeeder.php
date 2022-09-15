<?php

namespace Database\Seeds\Tenant\Onlineloans\Seeders;

use App\Models\Application\Organisation;
use Database\Seeds\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return [
            [
                'active_theme_id'    => 7,
                'name'               => 'Leads',
                'slug'               => 'leads',
                'themes'             => [1, 2, 3, 4, 5, 6, 7],
                'organisation_id'    => Organisation::slug('onlineloans'),
                'can_own_applications'  => 1,
            ],
            [
                'active_theme_id'       => 5,
                'name'                  => 'Price My Car',
                'slug'                  => 'pricemycar',
                'themes'                => [1, 2, 3, 4, 5],
                'organisation_id'       => Organisation::slug('pricemycar'),
                'can_own_applications'  => 1,
            ],
            [
                'active_theme_id'       => 5,
                'name'                  => 'Car Buyers',
                'slug'                  => 'carbuyers',
                'themes'                => [1, 2, 3, 4, 5],
                'organisation_id'       => Organisation::slug('carbuyers'),
                'can_own_applications'  => 1,
            ],
            [
                'active_theme_id'       => 5,
                'name'                  => 'Leadify',
                'slug'                  => 'leadify',
                'themes'                => [1, 2, 3, 4, 5],
                'organisation_id'       => Organisation::slug('leadify'),
                'can_own_applications'  => 1,
            ],
        ];
    }
}
