<?php

namespace Database\Seeds\Tenant\Onlineloans\Seeders;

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
                'name'            => 'Online Loans Default',
                'slug'            => 'online-loans-default',
                'organisation_id' => Organisation::slug('onlineloans'),
            ],
            [
                'id'              => 2,
                'name'            => 'iSelect A',
                'slug'            => 'iselect-a',
                'organisation_id' => Organisation::slug('onlineloans'),
            ],
            [
                'id'              => 3,
                'name'            => 'iSelect B',
                'slug'            => 'iselect-b',
                'organisation_id' => Organisation::slug('onlineloans'),
            ],
            [
                'id'              => 4,
                'name'            => 'Nodifi Default',
                'slug'            => 'nodifi-default',
                'organisation_id' => Organisation::slug('onlineloans'),
            ],
            [
                'id'              => 5,
                'name'            => 'Online Loans 2021',
                'slug'            => 'online-loans-2021',
                'organisation_id' => Organisation::slug('onlineloans'),
            ],
            [
                'id'              => 6,
                'name'            => 'Online Loans 2021 C',
                'slug'            => 'online-loans-2021-c',
                'organisation_id' => Organisation::slug('onlineloans'),
            ],
            [
                'id'              => 7,
                'name'            => 'Online Loans 2022 A',
                'slug'            => 'online-loans-2022-a',
                'organisation_id' => Organisation::slug('onlineloans'),
            ]
        ];
    }
}
