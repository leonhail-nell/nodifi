<?php

namespace Database\Seeders\DataMassage;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 *  Seeder convert all Secured into Asses
 *  https://positivegroup.atlassian.net/browse/FLEX1-6900.
 *
 *  php artisan  tenants:seed --class="Database\Seeders\DataMassage\UpdateLoanProductQuotesettingsSeeder" --tenants={TENANTGUID}
 */
class UpdateLoanProductQuotesettingsSeeder extends Seeder
{
    private $replaceRecords = [
        'Consumer Secured' => 'Consumer Asset',
        'Commercial Secured' => 'Commercial Asset',
    ];

    public function run(): void
    {
        foreach ($this->replaceRecords  as $from => $to) {
            // lets get all the records affected
            $ids = DB::table('quote_settings')->where('loan_product', $from)->get('id');
            $count = DB::table('quote_settings')->whereIn('id', $ids)->update(['loan_product' => $to]);

            $this->command->info(vsprintf('%d %s converted from `%s` to `%s`', [
                $count,
                Str::plural('record', $count),
                $from,
                $to,
            ]));
        }
    }
}
