<?php

namespace Database\Seeds\Tenant\Choice\Seeders;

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

    protected function data(): array
    {
        return array(
            [
                'id'              => 1,
                'name'            => 'Loan Market A',
                'slug'            => 'loan-market-a',
                'organisation_id' => Organisation::slug('choice')
            ],
            [
                'id'              => 2,
                'name'            => 'Nodifi Default',
                'slug'            => 'nodifi-default',
                'organisation_id' => Organisation::slug('choice')
            ],
            [
                'id'              => 3,
                'name'            => 'Choice A',
                'slug'            => 'choice-a',
                'organisation_id' => Organisation::slug('choice')
            ],
        );
    }
}
