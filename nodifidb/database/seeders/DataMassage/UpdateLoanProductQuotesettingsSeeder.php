<?php

namespace Database\Seeders\DataMassage;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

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

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $idUpdated = [];
        foreach ($this->replaceRecords  as $from => $to) {
            // lets get all the records affected
            $ids = DB::table('quote_settings')->where('loan_product', $from)->get()->pluck('id');
            DB::table('quote_settings')->whereIn('id', $ids)->update(['loan_product' => $to]);
            $this->command->info(
                count($ids)." records converted from '".$from."' to '".$to."'"
            );
        }
    }
}
