<?php

namespace Tests\Unit\FAM;

use Tests\TenancyTestCase;
use App\Http\Helpers\Console;

use App\Http\Helpers\JsonApi\ValidatorsHelpers;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\CommonHelpers;

use Illuminate\Support\Facades\URL;

use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Kind;
use App\Models\Application\Field;
use App\Models\Application\ValidationRule;
use App\Models\Application\Validation;
use App\Models\Flex\Flow;

use App\Nodifi\ValidationEngine\ValidationEngine;
use League\OAuth2\Server\ResourceServer;

class ValidationTest extends TenancyTestCase
{
    // See other Variables in Parent Class

	/**
     * Can be set to refresh / delete
     * null - recreates database. basically cleans it up
     * retain - retains data
     * delete - deletes tenant and database
     */
    protected $databaseSetting = 'retain';
    // Sometimes there's an issue where there are too many db connections,
    // Set this to true if you encouter it.
    protected $persistentConnection = false;
    // Add other seeders to be run on tenant here
    protected $seeders = ['DatabaseSeeder','FlexSeeder', 'FieldsTableSeeder', 'TestLocalFieldFlowSeeder'];

    const kindId_RequiredByKinds = 14;
    const kindId_IfThenElseCondition = 3;
    const field = 'being_sold_traded';
    const validate = 'being_sold_traded_required';

    private $headers = [
        'Accept' => 'application/vnd.api+json',
        'Content-Type' => 'application/vnd.api+json'
    ];

    protected $resource;
    protected $sortFields;


    public function testStart()
    {
        $this->start();
    }

    // ****** Add your testFunctions here ******************************

    public function testFieldValidationRuleRelationship()
    {
        $fields = Field::get();
        $validationRules = ValidationRule::get();

        $fields[0]->validationRules()->save($validationRules[0]);

        $relation = $validationRules[0]->field()->associate($fields[0]);

        $inverse_relation = $fields[0]->with('validationRules')->find($fields[0]->id);

        $assertion = isset($relation->field) && isset($inverse_relation->validationRules);


        if ($assertion) {
            Console::info("Field:", false);
            Console::log(json_encode($inverse_relation->toArray(), JSON_PRETTY_PRINT), false);
            Console::info("Validation Rule:", false);
            Console::log(json_encode($relation->toArray(), JSON_PRETTY_PRINT), false);
        }

        Console::assertion("Field-ValidationRule Relationship", $assertion, false);

        $this->assertTrue($assertion);
    }


    public function testFieldValidationRelationship()
    {

        $fields = Field::where('name', self::field)->first();
        $validation_rule = ValidationRule::where('name', self::validate)->first();

        $application = new Application();
        $application->save();

        $asset = new Asset();
        $asset->application_id = $application->id;
        $asset->kind_id = self::kindId_RequiredByKinds;
        $asset->save();

        ValidationEngine::validateApplication($application);
        $validation = Validation::get();
        $validation[0]->field_id = $fields->id;
        $validation[0]->save();

        $relation = $validation[0]->field()->associate($fields->find($fields->id));

        $inverse_relation = $fields->first()->with('validations')->find($fields->id);

        $assertion = isset($relation->field) && isset($inverse_relation->validations);

       	if ($assertion) {
            Console::info("Validation:", false);
            Console::log(json_encode($relation->toArray(), JSON_PRETTY_PRINT), false);
            Console::info("Field:", false);
            Console::log(json_encode($inverse_relation->toArray(), JSON_PRETTY_PRINT), false);
		}

        Console::assertion("Field-Validation Relationship", $assertion, false);

        $this->assertTrue($assertion);
    }


    public function testFieldFlowRelationship()
    {

        $fields = Field::get();
        $flows = Flow::get();

        $flows[0]->fields()->save($fields[0]);
        $fields[1]->flows()->save($flows[1]);

        $field = $flows[0]->fields()->first();
        $flow = $field->flows()->first();

        $assertion = !empty($field->toArray()) && !empty($flow->toArray());

        if ($assertion) {

            Console::info("Field:", false);
            Console::log(json_encode($field->toArray(), JSON_PRETTY_PRINT), false);

            Console::info("Flow:", false);
            Console::log(json_encode($flow->toArray(), JSON_PRETTY_PRINT), false);

        }

        Console::assertion("Flow-Field Relationship", $assertion, false);

        $this->assertTrue($assertion);
    }

    public function testValidationRuleFlowRelationship()
    {

        $flows = Flow::get();
        $validationRules = ValidationRule::get();

        $flows[0]->validationRules()->save($validationRules[0]);
        $validationRules[1]->flows()->save($flows[1]);

        $validationRule = $flows[0]->validationRules()->first();
        $flow = $validationRule->flows()->first();

        $assertion = !empty($validationRule->toArray()) && !empty($flow->toArray());

        if ($assertion) {

            Console::info("Flow:", false);
            Console::log(json_encode($flow->toArray(), JSON_PRETTY_PRINT), false);

            Console::info("Validation Rules:", false);
            Console::log(json_encode($validationRule->toArray(), JSON_PRETTY_PRINT), false);
        }

        Console::assertion("Flow-ValidationRule Relationship", $assertion, false);

        $this->assertTrue($assertion);
    }

    //************************************************************

    public function testEnd() {
        $this->end();
    }
}