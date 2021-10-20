<?php

namespace Database\Seeds\Tenant\Nodifi\Seeders;

use Database\Seeds\Tenant\OrganisationSeeder;

class OrganisationsTableSeeder extends OrganisationSeeder
{
    // ! IMPORTANT : ALWAYS PUT NEW RECORDS ON THE END OF THE ARRAY.
    //
    // Existing ids MUST NOT shift
    // DO NOT insert before or inbetween existing records.
    // DO NOT remove any records (we may add soft deletes / deactivation flags later)
    // Theme slugs MUST be kebab-case (the integrityCheck will catch this)

    protected function data(): Array
    {
        return array(
            [
                'name'            => 'Nodifi',
                'slug'            => 'nodifi',
            ],
            [
                'name'            => 'Nodifi-Test-Org-1',
                'slug'            => 'nodifi-test-org-1',
            ],
            [
                'name'            => 'Nodifi-Test-Org-2',
                'slug'            => 'nodifi-test-org-2',
            ],
        );
    }
}
