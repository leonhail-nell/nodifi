<?php

namespace Database\Seeders\Tenant\App;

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
                'name' => 'LMG',
                'slug' => 'lmg',
            ],
            [
                'id' => 2,
                'name' => 'Loan Market',
                'slug' => 'loan-market-c',
                'mail_config' => 'mail.loanmarket',
            ],
        ];
    }
}
