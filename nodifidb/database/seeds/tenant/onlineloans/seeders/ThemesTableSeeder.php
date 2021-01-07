<?php

namespace Database\Seeds\Tenant\OnlineLoans\Seeders;

use Database\Seeds\Tenant\ThemeSeeder;

class ThemesTableSeeder extends ThemeSeeder
{
    // ! IMPORTANT : ALWAYS PUT NEW RECORDS ON THE END OF THE ARRAY.
    //
    // Existing ids MUST NOT shift
    // DO NOT insert before or inbetween existing records.
    // DO NOT remove any records (we may add soft deletes / deactivation flags later)
    // Theme slugs MUST be kebab-case (the integrityCheck will catch this)

    protected function data(): array
    {
        return array(
            [
                'id'              => 1,
                'name'            => 'Online Loans Default',
                'slug'            => 'online-loans-default',
                'organisation_id' => 1
            ]
        );
    }
}
