<?php

namespace Tests\Feature\Regression\FLEX6477;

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

    abstract public function it_can_initiate_an_application_flow_for_a_single_applicant_consumer_asset(
        string $username,
        array $groupOptions,
        array $validGroups,
        ?int $owningGroup
    );

    public function userProvider(): array
    {
        // username, groups that should be returned, groups that may own applications, group to be used for app owner, whether or not the user can
        return [
            'u1_sf_tam1' => ['u1_sf_tam1', [1, 2, 3, 4, 5, 6, 7], [1, 2, 3], 4],
            'u2_sf_gam1' => ['u2_sf_gam1', [1, 2, 3, 4, 5, 6, 7], [1, 2, 3], 4],
            'u3_sf_gam2' => ['u3_sf_gam2', [3, 4, 5, 6], [3], 4],
            'u4_sf_introducer1' => ['u4_sf_introducer1', [2, 5, 6, 7], [2], 5],
            'u5_sf_introducer_support' => ['u5_sf_introducer_support', [2, 6], [2], 6],
            'u6_sf_support' => ['u6_sf_support', [], [], null],
            'u7_sf_introducer2' => ['u7_sf_introducer2', [2, 4, 5], [2], 4],
        ];
    }
}
