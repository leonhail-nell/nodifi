<?php

use Illuminate\Database\Seeder;

class ValidationRulesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Trancate validation tables.
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('validations')->truncate();
        DB::table('validation_rules')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Set the validator rules.
        DB::table('validation_rules')->insert([
            [ 'field_id' => 1, 'resource' => 'loans', 'strict' => '0', 'level' => 'field', 'name' => 'lead_purpose_required', 'value' => 'required', 'validator' => 'RequiredByKinds', 'data' => '{"kinds": [ "44", "45", "46", "47", "48", "49"]}'],
            
            [ 'field_id' => 166, 'resource' => 'assets', 'strict' => '0', 'level' => 'field', 'name' => 'being_sold_traded_required', 'value' => 'required', 'validator' => 'RequiredByKinds', 'data' => '{"kinds": ["14", "16", "18", "19", "20", "21", "22", "26", "27", "28", "29", "33", "34", "35", "36", "37", "38", "39", "40", "41", "42", "43", "44", "45", "46", "47", "48", "49"]}'],
            
            [ 'field_id' => 167, 'resource' => 'assets', 'strict' => '0', 'level' => 'field', 'name' => 'covered_by_insurance_required', 'value' => 'required', 'validator' => 'RequiredByKinds', 'data' => '{"kinds": ["14", "16", "18", "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31", "32", "33", "34", "35", "36", "37", "38", "39", "40", "41", "42", "43", "44", "45", "46", "47", "48", "49"]}' ],
            [ 'field_id' => 168, 'resource' => 'assets', 'strict' => '0', 'level' => 'field', 'name' => 'description_other_required', 'value' => 'required', 'validator' => 'RequiredByKinds', 'data' => '{"kinds": ["8", "9", "10", "11", "12", "26", "45"]}' ],
            [ 'field_id' => 169, 'resource' => 'assets', 'strict' => '0', 'level' => 'field', 'name' => 'financial_institution_required', 'value' => 'required', 'validator' => 'RequiredByKinds', 'data' => '{"kinds": ["3", "4", "5"]}' ],
            [ 'field_id' => 170, 'resource' => 'assets', 'strict' => '0', 'level' => 'field', 'name' => 'make_required', 'value' => 'required', 'validator' => 'RequiredByKinds', 'data' => '{"kinds": ["18", "19", "20", "21", "27", "28", "29", "33", "34", "35", "36", "37", "38", "39", "40", "41", "42", "43", "44", "45", "46", "47", "48", "49"]}' ],
            [ 'field_id' => 171, 'resource' => 'assets', 'strict' => '0', 'level' => 'field', 'name' => 'model_required', 'value' => 'required', 'validator' => 'RequiredByKinds', 'data' => '{"kinds": ["18", "19", "20", "21", "27", "28", "29", "33", "34", "35", "36", "37", "38", "39", "40", "41", "42", "43", "44", "45", "46", "47", "48", "49"]}' ],
            [ 'field_id' => 173, 'resource' => 'assets', 'strict' => '0', 'level' => 'field', 'name' => 'year_required', 'value' => 'required', 'validator' => 'RequiredByKinds', 'data' => '{"kinds": ["18", "19", "20", "21", "27", "28", "29", "33", "34", "35", "36", "37", "38", "39", "40", "41", "42", "43", "44", "45", "46", "47", "48", "49"]}' ],
            
            [ 'field_id' => 172, 'resource' => 'assets', 'strict' => '0', 'level' => 'field', 'name' => 'other_institution_conditionally_required', 'value' => 'validator', 'validator' => 'IfThenElseCondition', 'data' => '{"if": {"function": "and", "conditions": [{"field": "kind.id", "value": ["3", "4", "5"], "operator": "eq"}, {"field": "financial_institution", "value": "Other Institution", "operator": "eq"}]}, "else": {"field": "other_institution", "value": "", "operator": "empty"}, "then": {"field": "other_institution", "value": "", "operator": "required"}, "error": "Assets of this kind require the \'other_institution\' field to be populated if \'financial_institution\' is set to \'Other Institution\'. Otherwise, \'other_institution\' must be left blank."}' ],
        ]);
    }
}
