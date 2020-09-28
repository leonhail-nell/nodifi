<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ValidationRulesTestSeeder extends Seeder
{

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('validation_rules')->insert(
            [
                [
                    'field_id' => 162,
                    'resource' => 'assets',
                    'strict' => 1,
                    'level' => 'field',
                    'name' => 'asset_description',
                    'value' => 'validator',
                    'validator' => 'Laravel',
                    'data' => '{
                        "rule": "required"
                    }'
                ],
                [
                    'field_id' => 145,
                    'resource' => 'expenses',
                    'strict' => 0,
                    'level' => 'field',
                    'name' => 'lead_expense_type',
                    'value' => 'validator',
                    'validator' => 'Laravel',
                    'data' => '{
                        "rule": "in:Accommodation Expense,Card & Credit Payment,Living Expenses,Loan Payment - Asset Finance,
                                Loan Payment - Other,Loan Payment - Property Investment,Other Expense"
                    }'
                ]
            ]
        );
    }
}
