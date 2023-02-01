<?php

namespace Tests\Unit;

use App\Http\Helpers\CommonHelpers;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Models\Application\Part;
use App\Models\Application\ValidationRule;
use App\Nodifi\ValidationEngine\ValidationEngine;
use App\Traits\TestLogging;
use Tests\TenantedTestCase;

class PartKindValidatorTest extends TenantedTestCase
{
    use TestLogging;

    public function partKindValidatorProvider(): array
    {
        return [
            // Personal part references
            'A loan (individual) has 2 parts (reference personal)' => [['2-5'], 2, null, ['2-6'], null, null, '3-12', '2-5', 2, true, 1],
            'A loan (sole trader) has 1 part (reference personal)' => [['2-5'], 2, null, ['2-6'], null, null, '3-12', '2-6', 1, true, 1],
            'A loan (company) has 1 part (reference personal)' => [['2-5'], 2, null, ['2-6'], null, null, '3-12', '2-2', 1, false, 0],
            'A loan (partnership) has 1 part (reference personal)' => [['2-5'], 2, null, ['2-6'], null, null, '3-12', '2-3', 1, false, 0],
            'A loan (trust) has 1 part (reference personal)' => [['2-5'], 3, null, ['2-6'], null, null, '3-12', '2-4', 1, false, 0],
        ];
    }

    /**
     * @test
     *
     * @dataProvider partKindValidatorProvider
     */
    public function it_validates_that_a_loan_application_has_the_right_number_of_parts(
        $requiredKinds,
        $requiredMin,
        $requiredMax,
        $optionalKinds,
        $optionalMin,
        $optionalMax,
        $partKind,
        $validatableKind,
        $partsCount,
        $expectation,
        $strict
    ) {
        factory(ValidationRule::class)
            ->states('loans', 'lenient')
            ->create([
                'name' => 'PartKindValidatorTest',
                'value' => null,
                'validator' => 'PartKind',
                'strict' => $strict,
                'data' => [
                    'validatable' => [
                        'required' => [
                            [
                                'kinds' => $requiredKinds, // Indivial (Loan)
                                'min' => $requiredMin,
                                'max' => $requiredMax,
                            ],
                        ],
                        'optional' => [
                            [
                                'kinds' => $optionalKinds, // Sole Trader (Loan)
                                'min' => $optionalMin,
                                'max' => $optionalMax,
                            ],
                        ],
                    ],
                    'related' => [
                        'relationship' => 'childParts',
                        'kinds' => [$partKind], // Reference - Personal (Part)
                    ],
                ],
            ]);

        $application = factory(Resources::getClass('applications'))->create();
        $kind = Resources::getModel('kinds')->find($validatableKind);

        $loan = factory(Loan::class)->make();
        $loan->application()->associate($application);
        $loan->kind()->associate($kind);
        $loan->save();

        factory(Resources::getClass('parts'), $partsCount)->make()->each(function (Part $part) use ($kind, $loan) {
            $part->kind()->associate($kind);
            $part->parent()->associate($loan);
            $part->save();
        });

        $validations = ValidationEngine::validateResource($application->refresh(), 'loans', $loan->id);
        $validation = array_pop($validations);

        $this->assertSame($expectation, $validation->passed);
    }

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
                ],
            ],
        ];

        $partKind = '3-12';
        $related = [
            'relationship' => 'childParts',
            'kinds' => [$partKind], // Reference - Personal (Part)
        ];

        $this->makeRule($validatable, $related);

        $application = factory(Application::class)->make();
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
            'kinds' => [$partKind], // Applicant (Part)
        ];

        $rule = $this->makeRule($validatable, $related);

        $this->description("Tests Loan-Part Kinds Relationship. Using Rule: \n".
                            json_encode($rule->data, JSON_PRETTY_PRINT));

        $application = factory(Application::class)->make();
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

    private function makeRule($validatable, $related)
    {
        // remove all other rules to get a consistent test env
        return Resources::getModel('validation-rules')->forceCreate([
            'id' => 'test-29',
            'active' => 1,
            'field_id' => null,
            'resource' => 'loans',
            'strict' => '0',
            'level' => 'record',
            'name' => 'PartKindValidator_Test',
            'value' => null,
            'validator' => 'PartKind',
            'data' => [
                'validatable' => $validatable,
                'related' => $related,
            ],
        ]);
    }

    private function runScenario($application, $kinds, $validatableKind, $partKind, $partsCount, $expectedAssertion, $messages)
    {
        [$passing, $failing] = $messages;

        $loan = factory(Loan::class)->make();
        $loan->application()->associate($application);
        $loan->kind()->associate($kinds::find($validatableKind));
        $loan->save();

        for ($count = 1; $count <= $partsCount; $count++) {
            $part = factory(Part::class)->make();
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
                'id' => $loan->id,
                'kind_id' => $loan->kind()->first()->id,
                'kind' => $loan->kind()->first()->name,
                'parts' => array_map(function ($part) {
                    return [
                        'id' => $part->id,
                        'kind_id' => $part->kind()->first()->id,
                        'kind' => $part->kind()->first()->name,
                    ];
                }, $loanParts),
                'validations' => array_map(function ($validation) {
                    return [
                        'id' => $validation->id,
                        'passed' => $validation->passed,
                        'message' => $validation->message,
                    ];
                }, $loan->validations()->get()->all()),
            ],
        ]);

        $this->assertTrue($assertion);
    }
}
