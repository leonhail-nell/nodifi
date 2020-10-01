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
                    'name' => 'asset_description_required',
                    'value' => 'validator',
                    'validator' => 'Laravel',
                    'data' => '{
                        "rule": "required"
                    }'
                ],
                [
                    'field_id' => 164,
                    'resource' => 'assets',
                    'strict' => 1,
                    'level' => 'field',
                    'name' => 'bank_account_name_in',
                    'value' => 'validator',
                    'validator' => 'Laravel',
                    'data' => '{
                        "rule": "in:Banco De Oro,Security Bank"
                    }'
                ]
            ]
        );
    }
}
