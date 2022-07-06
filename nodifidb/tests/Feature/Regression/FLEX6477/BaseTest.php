<?php

namespace Tests\Feature\Regression\FLEX6477;

use App\Http\Helpers\JsonApi\Resources;
use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use FLEX1_6477Seeder;
use Laravel\Passport\Passport;
use Tests\Concerns\FiltersJsonApiRequests;
use Tests\TenantedTestCase;

/**
 * Objective: Assert user and group options for user and new applications.
 *
 * @group Regression
 * @group FLEX-6477
 */
abstract class BaseTest extends TenantedTestCase
{
    use MakesJsonApiRequests;
    use FiltersJsonApiRequests;

    /** @var class-string[] */
    protected array $seeders = [
        FLEX1_6477Seeder::class,
    ];

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->actor());
    }

    public function groupName(int $groupId): string
    {
        return "g{$groupId}";
    }

    abstract protected function actor(): User;

    abstract public function it_returns_correct_application_owner_options();

    abstract public function it_returns_correct_application_group_options();

    /**
     * Must return an iterator in the form of username, groupId, successStatus.
     *
     * i.e. yield ['username', 1, true];
     */
    abstract public function userProvider(): iterable;

    /**
     * @test
     * @dataProvider userProvider
     */
    public function it_can_initiate_an_application_flow_for_a_single_applicant_consumer_asset(string $username, int $owningGroup, bool $validGroupOwner)
    {
        $owner = Resources::getModel('users')->firstWhere('username', $username);
        $group = Resources::getModel('groups')->firstWhere('name', $this->groupName($owningGroup));

        $applicationId = $this
            ->postJsonApi(route('api:v1:applications.create'), [
                'run-template' => 'consumer-individual',
            ], (array) $this->payload('template/consumer-individual-application', [
                'groupId' => $group->getKey(),
                'ownerId' => $owner->getKey(),
            ]))
            ->assertStatus($validGroupOwner ? 201 : 422)
            ->json('data.id');

        if ($validGroupOwner) {
            $this->assertNotNull($applicationId);

            /** @var \App\Models\Application\Application $application */
            $application = Resources::getModel('applications')->with('owner', 'group', 'loan', 'parts', 'sub')->find($applicationId);

            $this->assertTrue($application->owner->is($owner));
            $this->assertTrue($application->group->is($group));
            $this->assertNotNull($application->sub);
            $this->assertNotEmpty($application->parts);
            $this->assertTrue($application->parts->contains('kind_id', '3-2'));

            // Consumer individual
            $this->assertEquals('2-5', $application->loan->kind_id);
            $this->assertEquals('No', $application->loan->finance_for_business_purposes);
        }
    }
}
