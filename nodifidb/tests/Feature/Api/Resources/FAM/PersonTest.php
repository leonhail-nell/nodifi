<?php

namespace Tests\Feature\Api\Resources\FAM;

use App\Http\Helpers\JsonApi\Resources;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class PersonTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /**
     * @test
     * @dataProvider invalidCreditScoreDataProvider
     */
    public function it_cannot_create_a_people_resource_with_invalid_credit_score($comprehensiveCreditScore)
    {
        $this
            ->withResourceType('people')
            ->doCreate([
                'type' => 'people',
                'attributes' => [
                    'comprehensive_credit_score' => $comprehensiveCreditScore,
                ],
            ])
            ->assertStatus(422);

        $this->assertTrue(Resources::getModel('people')->doesntExist());
    }

    /**
     * @test
     * @dataProvider invalidCreditScoreDataProvider
     */
    public function it_cannot_update_a_people_resource_with_invalid_credit_score($comprehensiveCreditScore)
    {
        /** @var \App\Models\Application\Person $person */
        $person = FactoryHelpers::factory('people')->create([
            'comprehensive_credit_score' => 800,
        ]);

        $this
            ->withResourceType('people')
            ->doUpdate([
                'type' => 'people',
                'id' => (string) $person->getKey(),
                'attributes' => [
                    'comprehensive_credit_score' => $comprehensiveCreditScore,
                ],
            ])
            ->assertStatus(422);

        $this->assertSame(800, $person->fresh()->comprehensive_credit_score);
    }

    /**
     * @test
     * @dataProvider validCreditScoreDataProvider
     */
    public function it_can_create_a_people_resource_with_valid_credit_score(?int $comprehensiveCreditScore)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        $this
            ->withResourceType('people')
            ->doCreate([
                'type' => 'people',
                'attributes' => [
                    'first_name' => 'John',
                    'middle_name' => 'Jonah',
                    'last_name' => 'Jameson',
                    'comprehensive_credit_score' => $comprehensiveCreditScore,
                ],
                'relationships' => [
                    'application' => [
                        'data' => [
                            'type' => 'applications',
                            'id' => (string) $application->getKey(),
                        ],
                    ],
                ],
            ])
            ->assertStatus(201);

        $this->assertSame(
            $comprehensiveCreditScore,
            Resources::getModel('people')->where([
                'first_name' => 'John',
                'middle_name' => 'Jonah',
                'last_name' => 'Jameson',
            ])->value('comprehensive_credit_score')
        );
    }

    /**
     * @test
     * @dataProvider validCreditScoreDataProvider
     */
    public function it_can_update_a_people_resource_with_valid_credit_score(?int $comprehensiveCreditScore)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        /** @var \App\Models\Application\Person $person */
        $person = FactoryHelpers::factory('people')->create([
            'application_id' => (string) $application->getKey(),
            'comprehensive_credit_score' => 500,
        ]);

        $this
            ->withResourceType('people')
            ->doUpdate([
                'type' => 'people',
                'id' => (string) $person->getKey(),
                'attributes' => [
                    'comprehensive_credit_score' => $comprehensiveCreditScore,
                ],
            ])
            ->assertStatus(200);

        $this->assertSame($comprehensiveCreditScore, $person->fresh()->comprehensive_credit_score);
    }

    public function invalidCreditScoreDataProvider(): iterable
    {
        yield 'Invalid Negative Integer' => [-1000];
        yield 'Invalid Positive Integer' => [1201];
        yield 'String' => ['Average'];
        yield 'Float' => [1.20];
    }

    public function validCreditScoreDataProvider(): iterable
    {
        yield 'Negative Integer' => [-999];
        yield 'Positive Integer' => [1200];
        yield 'Value between -999 and 1200' => [850];
        yield 'Null' => [null];
    }
}
