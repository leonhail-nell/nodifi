<?php

namespace Database\Seeds\Tenant\Medezi\Seeders;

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
        return [
            [
                'id'              => 1,
                'name'            => 'Medezi A',
                'slug'            => 'medezi-a',
                'organisation_id' => Organisation::slug('medezi'),
            ],
            [
                'id'              => 2,
                'name'            => 'Nodifi Default',
                'slug'            => 'nodifi-default',
                'organisation_id' => Organisation::slug('medezi'),
            ]
        ];
    }
}
