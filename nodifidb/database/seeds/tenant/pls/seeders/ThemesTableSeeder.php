<?php

namespace Database\Seeds\Tenant\Pls\Seeders;

use App\Models\Application\Organisation;
use Database\Seeds\Tenant\ThemeSeeder;

class ThemesTableSeeder extends ThemeSeeder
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
                'id'              => 1,
                'name'            => 'Positive Lending Solutions 2021',
                'slug'            => 'positive-lending-solutions-2021',
                'organisation_id' => Organisation::slug('pls')
            ],
        );
    }
}
