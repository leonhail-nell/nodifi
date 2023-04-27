<?php

namespace Database\Seeders\Tenant\Nodifi;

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
                'name' => 'Nodifi Default',
                'slug' => 'nodifi-default',
                'organisation_id' => Organisation::slug('nodifi'),
            ],
            [
                'id' => 2,
                'name' => 'Nodifi Test Theme A',
                'slug' => 'nodifi-test-theme-a',
                'organisation_id' => Organisation::slug('nodifi'),
            ],
            [
                'id' => 3,
                'name' => 'Nodifi Test Theme A',
                'slug' => 'nodifi-test-theme-b',
                'organisation_id' => Organisation::slug('nodifi'),
            ],
            [
                'id' => 4,
                'name' => 'Test Org A Test Theme A',
                'slug' => 'test-org-a-test-theme-a',
                'organisation_id' => Organisation::slug('nodifi-test-org-1'),
            ],
            [
                'id' => 5,
                'name' => 'Test Org A Test Theme B',
                'slug' => 'test-org-a-test-theme-b',
                'organisation_id' => Organisation::slug('nodifi-test-org-1'),
            ],
            [
                'id' => 6,
                'name' => 'Test Org B Test Theme A',
                'slug' => 'test-org-b-test-theme-a',
                'organisation_id' => Organisation::slug('nodifi-test-org-2'),
            ],
            [
                'id' => 7,
                'name' => 'Test Org B Test Theme B',
                'slug' => 'test-org-b-test-theme-b',
                'organisation_id' => Organisation::slug('nodifi-test-org-2'),
            ],
            [
                'id' => 8,
                'name' => 'Positive Salary Packaging Theme A',
                'slug' => 'psp-a',
                'organisation_id' => Organisation::slug('nodifi'),
            ],
            [
                'id' => 9,
                'name' => 'LMG A',
                'slug' => 'lmg-a',
                'organisation_id' => Organisation::slug('nodifi'),
            ],
        ];
    }
}
