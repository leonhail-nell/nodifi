<?php

namespace Tests\Feature\Api;

use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\CommonHelpers;
use App\Http\Helpers\Tests\FactoryHelpers;
use App\Traits\TestLogging;
use Tests\ApiTestCase;

class StrictRelatedRequiredTest extends ApiTestCase
{
    use TestLogging;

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

    private $validatorName = 'RelatedRequired';

    private $httpMethod = '';
    private $scenarioType = '';

    // This runs every for testFunction
    public function setUp(): void
    {
        parent::setUp();
    }

    // Add any one time initializations here
    protected function init() {}

    public function testStart()
    {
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
        $rule->active    = 1;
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

        $this->description("Tests a strict validator that's a non laravel rule. Rule: \n" . json_encode($rule->toArray(), JSON_PRETTY_PRINT));

        // * FAILING

        $this->scenario('[POST] Application request with no loan relationship in body');

        $this->httpMethod = 'post';
        $this->scenarioType = 'failing';

        $response = $this->postRequest($resource);
        $content = json_decode($response->content());

        $assertion = isset($content->exception);

        $assertion = isset($content->exception);
        $expects = "Response to have an exception and with the validator error message";
        $actual = $assertion ? $expects : "There is something wrong. Check debug.";

        $this->result($assertion);
        $this->expected($expects);
        $this->actual($actual);

        $this->debug([
            'endpoint' => $this->endpoint(),
            'request_body' => $this->body,
            'exception' => $content->exception ?? 'none',
            'message' => $content->message ?? 'none',
            'content' => CommonHelpers::limitStrLen(json_encode($content, JSON_PRETTY_PRINT)),
        ]);

        $this->log();

        $this->assertTrue($assertion);

        // -------------------------------------------------------------------------------

        $this->scenario('[PATCH] Application request with more than 1 loan relationships in body');

        $this->httpMethod = 'patch';
        $this->scenarioType = 'failing';

        $application = FactoryHelpers::makeResource('applications');

        $response = $this->patchRequest($resource, $application->id);
        $content = json_decode($response->content());

        $assertion = isset($content->exception);
        $expects = "Response to have an exception and with the validator error message";
        $actual = $assertion ? $expects : "There is something wrong. Check debug.";

        $this->result($assertion);
        $this->expected($expects);
        $this->actual($actual);

        $this->debug([
            'endpoint' => $this->endpoint(),
            'request_body' => $this->body,
            'exception' => $content->exception ?? 'none',
            'message' => $content->message ?? 'none',
            'content' => CommonHelpers::limitStrLen(json_encode($content, JSON_PRETTY_PRINT)),
        ]);

        $this->log();

        $this->assertTrue($assertion);

        // ----------------------------------------------------------------------------------

        /**
         * NOTE: you can only delete relationships from a resource using the following url format:
         *
         * * api/v1/{resource}/{record}/relationships/{related}
         *
         * NOTE: src - https://laravel-json-api.readthedocs.io/en/latest/features/http-clients/#remove-from-relationship
         *
         * * which automatically doesn't provide access to POST/DELETE methods if the relationship is HasOne
         * * e.g. Application HasOne Loan
         *         */

        $this->scenario('[DELETE] Loan relationship from application endpoint');

        $this->httpMethod = 'delete';
        $this->scenarioType = 'failing';

        $application = FactoryHelpers::makeResource('applications');
        $this->loan = FactoryHelpers::makeResource('loans');
        $application->loan()->save($this->loan);

        $response = $this->deleteRequest($resource, $application->id);
        $content = json_decode($response->content());

        $assertion = isset($content->exception) && str_contains($content->message, 'not supported');
        $expects = "Response to have an exception saying that HTTP Method is not supported.";
        $actual = $assertion ? $expects : "There is something wrong. Check debug.";

        $this->result($assertion, true);
        $this->expected($expects);
        $this->actual($actual);

        $this->debug([
            'endpoint' => $this->endpoint(),
            'request_body' => $this->body,
            'exception' => $content->exception ?? 'none',
            'message' => $content->message ?? 'none',
            'content' => CommonHelpers::limitStrLen(json_encode($content, JSON_PRETTY_PRINT)),
        ]);

        $this->log();

        $this->assertTrue($assertion);

        // * PASSING

        $this->scenario('[POST] Application request with a single loan relationship');

        $this->httpMethod = 'post';
        $this->scenarioType = 'passing';

        $response = $this->postRequest($resource);
        $content = json_decode($response->content());

        $assertion = !isset($content->exception);
        $expects = "Expects no exception";
        $actual = $assertion ? $expects : "There is something wrong. Check debug.";

        $this->result($assertion);
        $this->expected($expects);
        $this->actual($actual);

        $this->debug([
            'endpoint' => $this->endpoint(),
            'request_body' => $this->body,
            'exception' => $content->exception ?? 'none',
            'message' => $content->message ?? 'none',
            'content' => CommonHelpers::limitStrLen(json_encode($content, JSON_PRETTY_PRINT)),
        ]);

        $this->log();

        $this->assertTrue($assertion);

        // --------------------------------------------------------------------------

        $this->scenario('[PATCH] Application request with a single loan relationship');

        $this->httpMethod = 'patch';
        $this->scenarioType = 'passing';

        $application = FactoryHelpers::makeResource('applications');

        $response = $this->patchRequest($resource, $application->id);
        $content = json_decode($response->content());

        $assertion = !isset($content->exception);
        $expects = "Expects no exception";
        $actual = $assertion ? $expects : "There is something wrong. Check debug.";

        $this->result($assertion);
        $this->expected($expects);
        $this->actual($actual);

        $this->debug([
            'endpoint' => $this->endpoint(),
            'request_body' => $this->body,
            'exception' => $content->exception ?? 'none',
            'message' => $content->message ?? 'none',
            'content' => CommonHelpers::limitStrLen(json_encode($content, JSON_PRETTY_PRINT)),
        ]);

        $this->log();

        $this->assertTrue($assertion);
    }

    // ************************************************************

    public function testEnd()
    {
        $this->end();
    }

    protected function modifyRequestBody(&$body)
    {
        if ($this->httpMethod != 'delete')
        {
            switch($this->httpMethod)
            {
                case 'post':
                    $count = $this->scenarioType == 'passing' ? 1 : 0; break;
                case 'patch':
                    $count = $this->scenarioType == 'passing' ? 1 : 2; break;
                default:
                    $count = 0; break;
            }

            if ($count == 0) return;

            $relationships = [];
            $loans = FactoryHelpers::makeResource('loans', $count);

            if ($count == 1) {
                $relationships['loan']['data'] = ['type' => 'loans', 'id' => strval($loans->id)];
            } else {
                foreach ($loans as $loan) {
                    $relationships['loan']['data'][] = ['type' => 'loans', 'id' => strval($loan->id)];
                }
            }

            $group = FactoryHelpers::makeResource('groups');
            $relationships['group']['data'] = ['type' => 'groups', 'id' => strval($group->id)];

            $body['data']['relationships'] = $relationships;
        } else {
            $body['data'][] = [
                'type' => 'loans',
                'id' => strval($this->loan->id)
            ];
        }
    }

    protected function getOtherPaths(): string
    {
        $path = '';

        if ($this->httpMethod == 'delete') {
            $path = '/relationships/loan';
        }

        return $path;
    }
}
