<?php

namespace Tests\Feature\Regression\FLEX6477;

use App\User;
use Resources;

/**
 * @group Regression
 * @group FLEX-6477
 * @group TenantAppManager
 */
final class TenantAppManagerTest extends BaseTest
{
    protected function actor(): User
    {
        return $this->resolveActor('u1_sf_tam1', false);
    }

    /** @test */
    public function it_returns_correct_application_owner_options()
    {
        $this
            ->withResourceType('users')
            ->searchWithFilter('[[username~sf,email~sf];user-setting.can-select-app-owner-own=1;active=1]')
            ->assertOk()
            ->assertJsonFragment(['username' => 'u1_sf_tam1'])
            ->assertJsonFragment(['username' => 'u2_sf_gam1'])
            ->assertJsonFragment(['username' => 'u3_sf_gam2'])
            ->assertJsonFragment(['username' => 'u4_sf_introducer1'])
            ->assertJsonFragment(['username' => 'u5_sf_introducer_support'])
            ->assertJsonFragment(['username' => 'u7_sf_introducer2'])
            ->assertJsonMissing(['username' => 'u6_sf_support']);
    }

    /** @test */
    public function it_returns_correct_application_group_options()
    {
        $this
            ->withResourceType('groups')
            ->doSearch()
            ->assertOk()
            ->assertJsonFragment(['name' => 'g1', 'can-own-applications' => 0])
            ->assertJsonFragment(['name' => 'g2', 'can-own-applications' => 0])
            ->assertJsonFragment(['name' => 'g3', 'can-own-applications' => 0])
            ->assertJsonFragment(['name' => 'g4', 'can-own-applications' => 1])
            ->assertJsonFragment(['name' => 'g5', 'can-own-applications' => 1])
            ->assertJsonFragment(['name' => 'g6', 'can-own-applications' => 1])
            ->assertJsonFragment(['name' => 'g7', 'can-own-applications' => 1]);
    }

    /**
     * @test
     * @dataProvider userProvider
     */
    public function it_can_initiate_an_application_flow_for_a_single_applicant_consumer_asset(
        string $username,
        array $groupOptions,
        array $validGroups,
        ?int $owningGroup
    ) {
        if (is_null($owningGroup)) {
            $this->markTestSkipped("User with username `{$username}` cannot select their own app owner.");
        }

        $owner = Resources::getModel('users')->firstWhere('username', $username);
        $group = Resources::getModel('groups')->firstWhere('name', $this->groupName($owningGroup));

        $applicationId = $this
            ->postJsonApi(route('api:v1:applications.create'), [
                'run-template' => 'consumer-individual',
            ], [
                'data' => [
                    'type' => 'applications',
                    'attributes' => [
                        'finance-for-business-purposes' => 'No',
                    ],
                    'relationships' => [
                        'group' => [
                            'data' => [
                                'type' => 'groups',
                                'id' => "{$group->getKey()}",
                            ],
                        ],
                        'owner' => [
                            'data' => [
                                'type' => 'users',
                                'id' => "{$owner->getKey()}",
                            ],
                        ],
                    ],
                ],
            ])
            ->assertStatus(201)
            ->json('data.id');

        /** @var \App\Models\Application\Application $application */
        $application = Resources::getModel('applications')->with('owner', 'group', 'loan', 'parts', 'sub')->find($applicationId);

        $this->assertTrue($application->owner->is($owner));
        $this->assertTrue($application->group->is($group));
        $this->assertNotNull($application->sub);

        // Consumer individual
        $this->assertEquals('2-5', $application->loan->kind_id);
        $this->assertEquals('No', $application->loan->finance_for_business_purposes);
    }
}
