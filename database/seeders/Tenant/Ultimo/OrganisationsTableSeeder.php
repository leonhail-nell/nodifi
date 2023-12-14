<?php

namespace Database\Seeders\Tenant\Ultimo;

use Database\Seeders\Tenant\OrganisationSeeder;

class OrganisationsTableSeeder extends OrganisationSeeder
{
    protected function data(): array
    {
        return [
            [
                'name' => 'LMG',
                'slug' => 'lmg',
            ],
        ];
    }
}
