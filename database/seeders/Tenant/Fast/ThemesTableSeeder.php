<?php

namespace Database\Seeders\Tenant\Fast;

use App\Models\Application\Organisation;
use Database\Seeders\Tenant\ThemeSeeder;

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
        return [
            [
                'id' => 1,
                'name' => 'Loan Market A',
                'slug' => 'loan-market-a',
                'organisation_id' => Organisation::slug('fast'),
            ],
            [
                'id' => 2,
                'name' => 'Nodifi Default',
                'slug' => 'nodifi-default',
                'organisation_id' => Organisation::slug('fast'),
            ],
            [
                'id' => 3,
                'name' => 'Fast A',
                'slug' => 'fast-a',
                'organisation_id' => Organisation::slug('fast'),
            ],
            [
                'id' => 4,
                'name' => 'LMG A',
                'slug' => 'lmg-a',
                'organisation_id' => Organisation::slug('fast'),
            ],
        ];
    }
}
