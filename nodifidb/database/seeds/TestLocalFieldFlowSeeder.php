<?php

use Illuminate\Database\Seeder;

use App\Models\Application\Field;
use App\Models\Application\ValidationRule;
use App\Models\Flex\Flow;

use Database\Seeds\Flex\V1\Flows\Flex1Test1\Seeder as Flex1Test1Seeder;
use Database\Seeds\Flex\V1\Flows\Flex1Test2\Seeder as Flex1Test2Seeder;

class TestLocalFieldFlowSeeder extends Seeder
{
    const FIELDS = [
        ['name' => 'being_sold_traded'],
        ['name' => 'covered_by_insurance'],
        ['name' => 'description_other'],
        ['name' => 'financial_institution'],
        ['name' => 'make'],
        ['name' => 'model'],
        ['name' => 'other_institution'],
        ['name' => 'asset_description'],
        ['name' => 'asset_value'],
        ['name' => 'year_of_manufacture']
    ];
    
    const VALIDATION_RULES = [
        ['name' => 'being_sold_traded_required'],
        ['name' => 'covered_by_insurance_required'],
        ['name' => 'description_other_required'],
        ['name' => 'financial_institution_required'],
        ['name' => 'make_required'],
        ['name' => 'model_required'],
        ['name' => 'other_institution_conditionally_required'],
        ['name' => 'asset_description_required'],
        ['name' => 'asset_value_required'],
        ['name' => 'year_of_manufacture_required']
    ];

    const FLOWS = [
        ['slug' => 'flex-1-test-1'],
        ['slug' => 'flex-1-test-2'],
    ];
    
    const FIELD_FLOW_MAPPING = [
        ['flx1_flow_idx' => 0, 'fields' => [0, 1, 2, 3, 7, 8, 9]],
        ['flx1_flow_idx' => 1, 'fields' => [3, 4, 5, 6, 7, 8]],
    ];
    
    const VALIDATION_RULE_FLOW_MAPPING = [
        ['flx1_flow_idx' => 0, 'validation_rules' => [0, 1, 2, 3, 7, 8, 9]],
        ['flx1_flow_idx' => 1, 'validation_rules' => [3, 4, 5, 6, 7, 8]],
    ];
    
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            Flex1Test1Seeder::class,
            Flex1Test2Seeder::class,
        ]);
        
        $this->setFieldFlow();
        $this->setValidationRuleFlow();
    }
    
    static function field($idx)
    {
        if (is_null($idx)) return null;

        $name = SELF::FIELDS[$idx]['name'];
        return Field::where('name', $name)
                    ->where('record_type','assets')
                    ->first();
    }

    static function flow($idx)
    {
        if (is_null($idx)) return null;

        $slug = SELF::FLOWS[$idx]['slug'];
        return Flow::where('slug', $slug)->first();
    }
    
    static function validation_rule($idx)
    {
        if (is_null($idx)) return null;

        $name = SELF::VALIDATION_RULES[$idx]['name'];
        return ValidationRule::where('name', $name)->first();
    }
    
    public function setFieldFlow()
    {
        $mapping = SELF::FIELD_FLOW_MAPPING;
        
        foreach ($mapping as $map) {
            $flow = SELF::flow($map['flx1_flow_idx']);

            foreach ($map['fields'] as $fieldIdx) {

                $field = SELF::field($fieldIdx);
                // prevent duplicates
                if ($flow->fields()->where('field_id', $field->id)->count() == 0) {
                    $flow->fields()->save($field);
                }
            }
        }

        return;
    }
    
    public function setValidationRuleFlow()
    {
        $mapping = SELF::VALIDATION_RULE_FLOW_MAPPING;
        
        foreach ($mapping as $map) {
            $flow = SELF::flow($map['flx1_flow_idx']);

            foreach ($map['validation_rules'] as $fieldIdx) {

                $validation_rule = SELF::validation_rule($fieldIdx);
                // prevent duplicates
                if ($flow->validationRules()->where('validation_rule_id', $validation_rule->id)->count() == 0) {
                    $flow->validationRules()->save($validation_rule);
                }
            }
        }

        return;
    }
}
