<?php

namespace Database\Seeds\Tenant\Onlineloans\Seeders;

use Database\Seeds\Tenant\OrganisationSeeder;

class OrganisationsTableSeeder extends OrganisationSeeder
{
    // ! IMPORTANT : ALWAYS PUT NEW RECORDS ON THE END OF THE ARRAY.
    //
    // Existing ids MUST NOT shift
    // DO NOT insert before or inbetween existing records.
    // DO NOT remove any records (we may add soft deletes / deactivation flags later)
    // Theme slugs MUST be kebab-case (the integrityCheck will catch this)

    protected function data(): array
    {
        return [
            [
                'name'            => 'Online Loans',
                'slug'            => 'onlineloans',
            ],
            [
                'name'            => 'Price My Car',
                'slug'            => 'pricemycar',
            ],
            [
                'name'            => 'Car Buyers',
                'slug'            => 'carbuyers',
            ],
            [
                'name'            => 'Leadify',
                'slug'            => 'leadify',
            ],
        ];
    }
}
