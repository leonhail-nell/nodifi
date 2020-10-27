<?php

namespace Tests\Feature\Fam;

use Tests\TenancyTestCase;
use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\FactoryHelpers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;

class PartsStructureTest extends TenancyTestCase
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
    protected $seeders = ['KindsTableSeeder'];
    protected $debug = false;

    private $namespace = 'api/v1';
    private $headers = [
        'Accept' => 'application/vnd.api+json',
        'Content-Type' => 'application/vnd.api+json'
    ];

    private $application;

    // This runs every for testFunction
    public function setUp(): void {
        parent::setUp();

        URL::forceRootUrl("http://{$this->domain}");
    }

    // Add any one time initializations here
    protected function init() {
          // note: we shouldn't check for strict rules for json api tests
          DB::table('validation_rules')->where('strict', 1)->update([
            'strict' => 0,
        ]);
    }

    public function testStart() {
        $this->start();
    }

    // ****** Add your testFunctions here ******************************

    public function testStructure()
    {
        $this->buildBusinessStructure();

        $include = '?include=parts,loan,businesses,people,references';
        $response = $this->getJson("{$this->namespace}/applications$include", $this->headers);

        $content = json_decode($response->content());

        $applicationData = array_pop($content->data);
        $includedResources = $content->included;

        $debugData = [
            'application' => [
                'id' => $applicationData->id,
                'relationships' => []
            ]
        ];

        foreach($includedResources as $resource)
        {
            $type = $resource->type;
            $relationships = $resource->relationships;

            if ($type == 'parts') continue;

            $resourceData = [
                'id' => $resource->id,
                'kind' => $this->getRelatedRecord($relationships->kind, 'name'),
            ];

            $parentParts = array_keys(Resources::getRelated($type), 'parent-parts');
            $childParts = array_keys(Resources::getRelated($type), 'child-parts');

            if ($parentParts) {
                $this->addParts($resourceData, $relationships, 'parent-parts');
            }

            if ($childParts) {
                $this->addParts($resourceData, $relationships, 'child-parts');
            }

            $debugData['application']['relationships'][$type][] = $resourceData;
        }

        Console::dump(json_encode($debugData, JSON_PRETTY_PRINT), $this->debug);

        $this->assertTrue(true);
    }

    // ************************************************************

    public function testEnd() {
        $this->end();
    }

    // * HELPERS ---------------------------------------------------------

    private function buildBusinessStructure()
    {
        $this->application = FactoryHelpers::makeResource('applications');

        $loanId = $this->createRecord('loans', 'Partnership');

        $businessCompany1 = $this->createRecord('businesses', 'Partnership');
        //1
        $this->createRecord('parts', 'Applicant', [
            ['parent', 'loans', $loanId],
            ['child', 'businesses', $businessCompany1],
        ]);

        $businessCompany2 = $this->createRecord('businesses', 'Company');
        //2
        $this->createRecord('parts', 'Partner', [
            ['parent', 'businesses', $businessCompany1],
            ['child', 'businesses', $businessCompany2],
        ]);

        $businessCompany3 = $this->createRecord('businesses', 'Company');
        //3
        $this->createRecord('parts', 'Partner', [
            ['parent', 'businesses', $businessCompany1],
            ['child', 'businesses', $businessCompany3],
        ]);

        $personIndividual = $this->createRecord('people', 'Individual');
        //4
        $this->createRecord('parts', 'Director', [
            ['parent', 'businesses', $businessCompany2],
            ['child', 'people', $personIndividual],
        ]);

        $businessCompany4 = $this->createRecord('businesses', 'Company');
        //5
        $this->createRecord('parts', 'Beneficial Owner', [
            ['parent', 'businesses', $businessCompany2],
            ['child', 'businesses', $businessCompany4],
        ]);
        //6
        $this->createRecord('parts', 'Director', [
            ['parent', 'businesses', $businessCompany3],
            ['child', 'businesses', $businessCompany4],
        ]);

        $personIndividual2 = $this->createRecord('people', 'Individual');
        //7
        $this->createRecord('parts', 'Director', [
            ['parent', 'businesses', $businessCompany3],
            ['child', 'people', $personIndividual2],
        ]);

        $personIndividual3 = $this->createRecord('people', 'Individual');
        //8
        $this->createRecord('parts', 'Partner', [
            ['parent', 'businesses', $businessCompany4],
            ['child', 'people', $personIndividual3],
        ]);

        $personIndividual4 = $this->createRecord('people', 'Individual');
        //9
        $this->createRecord('parts', 'Partner', [
            ['parent', 'businesses', $businessCompany4],
            ['child', 'people', $personIndividual4],
        ]);


        $referenceId1 = $this->createRecord('references', 'Accountant');
        //10
        $this->createRecord('parts', 'Reference - Accountant', [
            ['parent', 'loans', $loanId],
            ['child', 'references', $referenceId1],
        ]);

        $referenceId2 = $this->createRecord('references', 'Business');
        //11
        $this->createRecord('parts', 'Reference - Business', [
            ['parent', 'loans', $loanId],
            ['child', 'references', $referenceId2],
        ]);

        $referenceId3 = $this->createRecord('references', 'Business');
        //12
        $this->createRecord('parts', 'Reference - Business', [
            ['parent', 'loans', $loanId],
            ['child', 'references', $referenceId3],
        ]);
    }

    private function createRecord($resource, $kind, $relationshipData = [])
    {
        $body = $this->generateRequestBody($resource);

        // Application Relationship
        $relationshipData[] = [ 'application', 'applications', $this->application->id ];

        // Kind Relationship
        $kinds = Resources::getClass('kinds');
        $kind = $kinds::where([ 'resource' => $resource, 'name' => $kind])->first();

        if ($kind === null)
        {
            Console::warning("Kind: $kind for Resource: $resource does not exist. Please check kinds records.", $this->debug, false);

            $this->assertTrue(false); die();
        }

        $relationshipData[] = [ 'kind', 'kinds', $kind->id ];

        // Add relationships
        $this->addRelationship($body, $relationshipData, $resource);

        $response = $this->postJson("{$this->namespace}/$resource", $body, $this->headers);

        $content = json_decode($response->content());

        if (!isset($content->data)) {
            dd(json_encode($body), $content);
        }

        Console::log("POST {$this->namespace}/$resource \tRecord created with id: ".$content->data->id, false);

        $this->refreshURL();

        return $content->data->id;
    }

    private function generateRequestBody(String $resource)
    {
        $body = array(
            'data' => [
                'type' => $resource
            ],
        );

        if ($attributes = $this->generateAttributes($resource)) {
            $body['data']['attributes'] = $attributes;
        }

        return $body;
    }

    private function generateAttributes(String $resource)
    {
        //  Make a eloquent record from factory. This doesn't save it to database.
        $dummyRecord = factory(Resources::getClass($resource))->make();
        $relationships = array_keys(Resources::getRelated($resource));

        // Get attributes and values (array)
        $attributes = json_decode($dummyRecord, true);

        $formattedAttr = [];
        foreach($attributes as $field => $value)
        {
            if (str_contains($field, 'id') || in_array($field, $relationships)) continue;

            $field = str_replace('_', '-', $field);
            $formattedAttr[$field] = $value;
        }

        return $formattedAttr;
    }

    private function addRelationship(&$body, $relationships, $resource)
    {
        $requiredRelationships = config("test.api.relationships.$resource");

        // exclude parts
        if ($resource !== 'parts' && $requiredRelationships) {
            foreach($requiredRelationships as $relationship => $resourceType)
            {
                $resource = FactoryHelpers::makeResource(($resourceType));

                $body['data']['relationships'][$relationship] = [
                    'data' => [
                        'type' => $resourceType,
                        'id' =>  (string) $resource->id,
                    ]
                ];
            }
        }

        if (empty($relationships)) return;

        foreach($relationships as $relationship)
        {
            list($name, $type, $id) = $relationship;

            $body['data']['relationships'][$name] = [
                'data' => [
                    'type' => $type,
                    'id' =>  (string) $id,
                ],
            ];
        }
    }

    private function logs($method, Array $data, $body = null)
    {
        list($resource, $response) = $data;

        Console::info("\nResource: $resource", $this->debug);
        Console::info('['.strtoupper($method).'] URL: ' . url()->current(), $this->debug);

        if (in_array($method, ['post', 'patch'])) {
            Console::log("Body:", $this->debug);
            Console::dump(json_encode($body, JSON_PRETTY_PRINT), $this->debug);
        }

        $content = json_decode($response->content());

        if ($content && property_exists($content, 'message')) {
            Console::warning("Error in Request", $this->debug);
            Console::alert($content->message, $this->debug);
        }
    }

    // Needs to be called every after Request in a single test function.
    // Not doing this will result to each request appending to the previous request
    private function refreshURL()
    {
        $this->refreshApplication();

        // required after refresh because it gets unloaded after application is refreshed
        tenancy()->initialize(tenancy()->findByDomain($this->domain));

        URL::forceRootUrl("http://{$this->domain}");
    }

    private function getRelatedRecord(Object $relationship, $fields)
    {
        $output = null;
        $data = $relationship->data;

        if (is_array($data))
        {
            $output = [];

            foreach($data as $identifer)
            {
                $type = $identifer->type;
                $id = $identifer->id;

                $class = Resources::getClass($type);
                $record = $class::find($id);

                if (is_string($fields)) {
                    $output[][$fields] = $record->$fields;
                }
                else if (is_array($fields))
                {
                    foreach($fields as $field) {
                        $output[][$field] = $record->$field;
                    }
                }
            }
        }
        else
        {
            $type = $data->type;
            $id = $data->id;

            $class = Resources::getClass($type);
            $record = $class::find($id);

            if (is_string($fields)) {
                $output = $record->$fields;
            }
            else if (is_array($fields)) {
                $output = [];

                foreach($fields as $field) {
                    $output[$field] = $record->$field;
                }
            }
        }

        return $output;
    }

    private function addParts(&$resourceData, $relationships, $role)
    {
        $parts = $relationships->$role;
        $data = $parts->data;

        foreach($data as $part)
        {
            $class = Resources::getClass($part->type);
            $record = $class::where('id', $part->id);
            $record = $record->with('kind')->first();

            if ($role == 'parent-parts')
            {
                $resourceData['parentParts'][] = [
                    'id' => $record->id,
                    'kind' => $record->kind->name,
                    'parent-id' => $record->parent_partable_id,
                    'parent-type' => $record->parent_partable_type,
                ];
            }
            else if ($role == 'child-parts') {
                $resourceData['childParts'][] = [
                    'id' => $record->id,
                    'kind' => $record->kind->name,
                    'child-id' => $record->child_partable_id,
                    'child-type' => $record->child_partable_type,
                ];
            }
        }
    }
}