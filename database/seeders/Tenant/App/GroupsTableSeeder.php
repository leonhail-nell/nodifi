<?php

namespace Database\Seeders\Tenant\App;

use Database\Seeders\Tenant\GroupSeeder;

class GroupsTableSeeder extends GroupSeeder
{
    protected function data(): array
    {
        return [
            [
                'name' => 'LMG',
                'slug' => 'lmg',
                'themes' => [1],
            ],
            [
                'name' => 'LMG Asset Finance',
                'slug' => 'lmg-asset-finance',
                'themes' => [1],
                'settings' => [
                    'canUseEquifax' => true,
                ],
            ],
            [
                'name' => 'Agile Finance Co',
                'slug' => 'agile-finance-co',
                'themes' => [1],
            ],
            [
                'name' => 'Magnolia Lane',
                'slug' => 'magnolia-lane',
                'themes' => [1],
            ],
            [
                'name' => 'ECarz',
                'slug' => 'ecarz',
                'themes' => [1],
            ],
            [
                'name' => 'Aim Finance',
                'slug' => 'aim-finance',
                'themes' => [1],
            ],
        ];
    }
}
