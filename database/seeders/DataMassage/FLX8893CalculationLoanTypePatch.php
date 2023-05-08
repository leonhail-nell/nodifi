<?php

namespace Database\Seeders\DataMassage;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * @link https://app.clickup.com/t/36609304/FLX-8893
 */
class FLX8893CalculationLoanTypePatch extends Seeder
{
    public function run(): void
    {
        //  set the calculations.app_loan_type = 'Personal Loan'
        DB::table('calculations as c')
            ->leftjoin('loans as l', 'c.application_id', '=', 'l.application_id')
            ->where('c.app_loan_type', 'Consumer Loan')
            ->where('l.loan_type', 'Unsecured')
            ->update([
                'c.app_loan_type' => 'Personal Loan',
            ]);

        //   set the calculations.app_loan_type = 'Consumer Asset'
        DB::table('calculations as c')
            ->leftjoin('loans as l', 'c.application_id', '=', 'l.application_id')
            ->where('c.app_loan_type', 'Consumer Loan')
            ->where('l.loan_type', '<>', 'Unsecured')
            ->update([
                'c.app_loan_type' => 'Consumer Asset',
            ]);
    }
}
