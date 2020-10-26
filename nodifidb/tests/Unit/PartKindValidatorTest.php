<?php

namespace Tests\Unit;

use Tests\TenancyTestCase;
use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\CommonHelpers;
use App\Http\Helpers\Tests\FactoryHelpers;
use App\Nodifi\ValidationEngine\ValidationEngine;
use App\Traits\TestLogging;

class PartKindValidatorTest extends TenancyTestCase
{
    use TestLogging;

    // See other Variables in Parent Class

	/**
     * Can be set to refresh / delete
     * null - recreates database. basically cleans it up
     * retain - retains data
     * delete - deletes tenant and database
     */
    protected $databaseSetting = null;
    // Sometimes there's an issue where there are too many db connections,
    // Set this to true if you encouter it.
    protected $persistentConnection = false;
    // Add other seeders to be run on tenant here
    protected $seeders = [];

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

    public function testLoanPartReferencePersonal()
    {
        $validatable = [
            'required' => [
                [
                    'kinds' => ['2-5'], // Individual (Loan)
                    'min' => 2,
                    'max' => null,
                ],
            ],
            'optional' => [
                [
                    'kinds' => ['2-6'], // Sole Trader (Loan)
                ]
            ],
        ];

        $partKind = '3-12';
        $related = [
            'relationship' => 'childParts',
            'kinds' => [$partKind] // Reference - Personal (Part)
        ];

        $rule = $this->makeRule($validatable, $related);

        $this->description("Tests Loan-Part Kinds Relationship. Using Rule: \n" .
                            json_encode($rule->data, JSON_PRETTY_PRINT));

        $application = FactoryHelpers::makeResource('applications');
        $kinds = Resources::getClass('kinds');

        // ====================================================================

        $this->scenario('A Loan (Invidiual) has 2 parts (Reference Personal)');

        $validatableKind = '2-5';
        $messages = ['Validation is passing', 'Validation is failing'];
        $partsCount = 2;

        $this->runScenario($application, $kinds, $validatableKind, $partKind, $partsCount, true, $messages);

        // ====================================================================

        $this->scenario('A Loan (Sole Trader) has 1 part (Reference Personal)');

        $validatableKind = '2-6';
        $messages = ['Validation is passing', 'Validation is failing'];
        $partsCount = 1;

        $this->runScenario($application, $kinds, $validatableKind, $partKind, $partsCount, true, $messages);

        // ======================================================================

        $this->scenario('A Loan (Company, Partnership, Trust) has 1 part (Reference Personal)');

        $kind = CommonHelpers::randomize(['2-3', '2-4', '2-5'], 1);

        $validatableKind = array_pop($kind);
        $messages = ['Validation is failing', 'Validation is passing'];
        $partsCount = 1;

        $this->runScenario($application, $kinds, $validatableKind, $partKind, $partsCount, false, $messages);
    }

    public function testLoanPartApplication()
    {
        $validatable = [
            'required' => [
                [
                    'kinds' => ['2-2', '2-3', '2-4', '2-6'], // (Loan) Company, Partnership, Trust, Sole Trader
                    'min' => 1,
                    'max' => 1,
                ],
                [
                    'kinds' => ['2-5'], // Individual (Loan)
                    'min' => 1,
                    'max' => null,
                ],
            ],
        ];

        $partKind = '3-2';
        $related = [
            'relationship' => 'childParts',
            'kinds' => [$partKind] // Applicant (Part)
        ];

        $rule = $this->makeRule($validatable, $related);

        $this->description("Tests Loan-Part Kinds Relationship. Using Rule: \n" .
                            json_encode($rule->data, JSON_PRETTY_PRINT));

        $application = FactoryHelpers::makeResource('applications');
        $kinds = Resources::getClass('kinds');

        // ======================================================================

        $messages = ['Validation is passing', 'Validation is failing'];
        $expectedPassing = true;


        $this->scenario('A Loan (Company, Partnership, Trust, Sole Trader) has 1 part (Applicant)');

        $kind = CommonHelpers::randomize(['2-2', '2-3', '2-4', '2-6'], 1);

        $validatableKind = array_pop($kind);
        $partsCount = 1;

        $this->runScenario($application, $kinds, $validatableKind, $partKind, $partsCount, $expectedPassing, $messages);

        // ======================================================================

        $this->scenario('A Loan (Individual) has 3 parts (Applicant)');

        $validatableKind = '2-5';
        $partsCount = 3;

        $this->runScenario($application, $kinds, $validatableKind, $partKind, $partsCount, $expectedPassing, $messages);
    }

    // ************************************************************

    public function testEnd() {
        $this->end();
    }

    private function makeRule($validatable, $related)
    {
        // remove all other rules to get a consistent test env
        CommonHelpers::truncateTable('validation-rules');

        $rule = Resources::getModel('validation-rules');
        $rule->id        = 'test-29';
        $rule->active    = 1;
        $rule->field_id  = null;
        $rule->resource  = 'loans';
        $rule->strict    = '0';
        $rule->level     = 'record';
        $rule->name      = 'PartKindValidator_Test';
        $rule->value     = null;
        $rule->validator = 'PartKind';
        $rule->data      = [
            'validatable' => $validatable,
            'related' => $related,
        ];

        $rule->save();

        return $rule;
    }

    private function runScenario($application, $kinds, $validatableKind, $partKind, $partsCount, $expectedAssertion, $messages)
    {
        list($passing, $failing) = $messages;

        $loan = FactoryHelpers::makeResource('loans');
        $loan->application()->associate($application);
        $loan->kind()->associate($kinds::find($validatableKind));
        $loan->save();

        for($count = 1; $count <= $partsCount; $count++)
        {
            $part = FactoryHelpers::makeResource('parts');
            $part->kind()->associate($kinds::find($partKind));
            $part->parent()->associate($loan);
            $part->save();
        }

        $validations = ValidationEngine::validateResource($application, 'loans', $loan->id);
        $validations = array_pop($validations);

        $assertion = $validations->passed == $expectedAssertion;
        $expect = $passing;
        $actual = $assertion ? $expect : $failing;

        $this->result($assertion);
        $this->expected($expect);
        $this->actual($actual);

        $loanParts = $loan->childParts()->get()->all();

        $this->debug([
            'loan' => [
                'id'      => $loan->id,
                'kind_id' => $loan->kind()->first()->id,
                'kind'    => $loan->kind()->first()->name,
                'parts'   => array_map(function($part) {
                    return [
                        'id'      => $part->id,
                        'kind_id' => $part->kind()->first()->id,
                        'kind'    => $part->kind()->first()->name,
                    ];
                }, $loanParts),
                'validations' => array_map(function($validation) {
                    return [
                        'id' => $validation->id,
                        'passed' => $validation->passed,
                        'message' => $validation->message,
                    ];
                }, $loan->validations()->get()->all())
            ]
        ]);

        $this->log();

        $this->assertTrue($assertion);
    }
}