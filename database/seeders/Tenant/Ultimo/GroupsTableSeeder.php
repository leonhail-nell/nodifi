<?php

namespace Database\Seeders\Tenant\Ultimo;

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
                'name' => 'LMG Asset Finace',
                'slug' => 'lmg-asset-finance',
                'themes' => [1],
            ],
            [
                'name' => 'Agile Finance Co',
                'slug' => 'agile-finance-co',
                'themes' => [1],
            ],
        ];
    }
}
