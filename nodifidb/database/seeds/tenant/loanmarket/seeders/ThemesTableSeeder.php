<?php

namespace Database\Seeds\Tenant\Loanmarket\Seeders;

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
                'id' => 1,
                'name' => 'Loan Market A',
                'slug' => 'loan-market-a',
                'mail_config' => 'mail.loanmarket',
                'organisation_id' => Organisation::slug('loanmarket'),
            ],
            [
                'id' => 2,
                'name' => 'Nodifi Default',
                'slug' => 'nodifi-default',
                'mail_config' => 'mail.loanmarket',
                'organisation_id' => Organisation::slug('loanmarket'),
            ],
            [
                'id' => 3,
                'name' => 'Loan Market 2021',
                'slug' => 'loan-market-2021',
                'mail_config' => 'mail.loanmarket',
                'organisation_id' => Organisation::slug('loanmarket'),
            ],
            [
                'id' => 4,
                'name' => 'Loan Market B',
                'slug' => 'loan-market-b',
                'mail_config' => 'mail.loanmarket',
                'organisation_id' => Organisation::slug('loanmarket'),
            ],
            [
                'id' => 5,
                'name' => 'Loan Market C',
                'slug' => 'loan-market-c',
                'mail_config' => 'mail.loanmarket',
                'organisation_id' => Organisation::slug('loanmarket'),
            ],
            [
                'id' => 6,
                'name' => 'Loan Market D',
                'slug' => 'loan-market-d',
                'mail_config' => 'mail.loanmarket',
                'organisation_id' => Organisation::slug('loanmarket'),
            ],
            [
                'id' => 7,
                'name' => 'LMGAF',
                'slug' => 'loan-market-group-asset-finance-a',
                'organisation_id' => Organisation::slug('loanmarket'),
            ],
        ];
    }
}
