<?php

namespace Tests\Feature\Api;

use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\CommonHelpers;
use App\Http\Helpers\Tests\FactoryHelpers;
use App\Traits\TestLogging;
use Tests\ApiTestCase;

class StrictRelatedRequiredTest extends ApiTestCase
{
    // See other Variables in Parent Class

	/**
     * Can be set to refresh / delete
     * null - recreates database. basically cleans it up
     * retain - retains data
     * delete - deletes tenant and database
     */
    protected $databaseSetting;
    // Sometimes there's an issue where there are too many db connections,
    // Set this to true if you encouter it.
    protected $persistentConnection = false;
    // Add other seeders to be run on tenant here
    protected $seeders = [/* 'FieldsTableSeeder', 'ValidationRulesTableSeeder' */];

    protected $debug = false;

    private $validatorPath = '\\App\\Nodifi\\ValidationEngine\\Validators\\';
    private $validatorName = 'RelatedRequired';

    // This runs every for testFunction
    public function setUp(): void {
        parent::setUp();
    }

    // Add any one time initializations here
    protected function init() {}

    public function testStart() {
        $this->start();
    }

    // ****** Add your testFunctions here ******************************

    public function testValidator()
    {
        CommonHelpers::truncateTable('validation-rules');

        $rule = Resources::getModel('validation-rules');

        $resource = 'applications';
        $relationship = 'loan';
        $min = 1;
        $max = 1;

        $rule->id        = 'test-29';
        $rule->resource  = $resource;
        $rule->strict    = '1';
        $rule->level     = 'record';
        $rule->value     = 'validator';
        $rule->name      = 'strict_related_required_unit_test';
        $rule->validator = $this->validatorName;
        $rule->data      = [
            'related' => [
                'relationship' => $relationship,
                'min' => $min,
                'max' => $max
            ]
        ];

        $rule->save();

        // $application = FactoryHelpers::makeResource('applications');

        // * FAILING
        $response = $this->postRequest($resource);
        $content = json_decode($response->content());

        $assertion = isset($content->exception);

        dump($content);

        $this->assertTrue($assertion);

        // * PASSING
        config([
            "test.api.relationships.$resource" => [
                "loan" => "loans",
            ]
        ]);
        $response = $this->postRequest($resource);
        $content = json_decode($response->content());

        $assertion = !isset($content->exception);

        $this->assertTrue($assertion);
    }

    // ************************************************************

    public function testEnd() {
        $this->end();
    }
}