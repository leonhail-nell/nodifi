<?php

namespace Tests\Feature\Regression\FLEX6477;

use App\User;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

#[Group('Regression')]
#[Group('FLEX-6477')]
#[Group('GroupAppManager')]
final class IntroducerSupportTest extends Base
{
    public static function userProvider(): iterable
    {
        // username, group to be used for app owner, whether or not the request succeeds
        yield 'u1_sf_tam1, group 1' => ['u1_sf_tam1', 1, false];

        yield 'u1_sf_tam1, group 2' => ['u1_sf_tam1', 2, false];

        yield 'u1_sf_tam1, group 3' => ['u1_sf_tam1', 3, false];

        yield 'u1_sf_tam1, group 4' => ['u1_sf_tam1', 4, false];

        yield 'u1_sf_tam1, group 5' => ['u1_sf_tam1', 6, false];

        yield 'u1_sf_tam1, group 6' => ['u1_sf_tam1', 5, false];

        yield 'u1_sf_tam1, group 7' => ['u1_sf_tam1', 7, false];

        yield 'u2_sf_gam1, group 1' => ['u2_sf_gam1', 1, false];

        yield 'u2_sf_gam1, group 2' => ['u2_sf_gam1', 2, false];

        yield 'u2_sf_gam1, group 3' => ['u2_sf_gam1', 3, false];

        yield 'u2_sf_gam1, group 4' => ['u2_sf_gam1', 4, false];

        yield 'u2_sf_gam1, group 5' => ['u2_sf_gam1', 5, false];

        yield 'u2_sf_gam1, group 6' => ['u2_sf_gam1', 6, true];

        yield 'u2_sf_gam1, group 7' => ['u2_sf_gam1', 7, false];

        yield 'u3_sf_gam2, group 1' => ['u3_sf_gam2', 1, false];

        yield 'u3_sf_gam2, group 2' => ['u3_sf_gam2', 2, false];

        yield 'u3_sf_gam2, group 3' => ['u3_sf_gam2', 3, false];

        yield 'u3_sf_gam2, group 4' => ['u3_sf_gam2', 4, false];

        yield 'u3_sf_gam2, group 5' => ['u3_sf_gam2', 5, false];

        yield 'u3_sf_gam2, group 6' => ['u3_sf_gam2', 6, true];

        yield 'u3_sf_gam2, group 7' => ['u3_sf_gam2', 7, false];

        yield 'u4_sf_introducer1, group 1' => ['u4_sf_introducer1', 1, false];

        yield 'u4_sf_introducer1, group 2' => ['u4_sf_introducer1', 2, false];

        yield 'u4_sf_introducer1, group 3' => ['u4_sf_introducer1', 3, false];

        yield 'u4_sf_introducer1, group 4' => ['u4_sf_introducer1', 4, false];

        yield 'u4_sf_introducer1, group 5' => ['u4_sf_introducer1', 5, false];

        yield 'u4_sf_introducer1, group 6' => ['u4_sf_introducer1', 6, true];

        yield 'u4_sf_introducer1, group 7' => ['u4_sf_introducer1', 7, false];

        yield 'u5_sf_introducer_support, group 1' => ['u5_sf_introducer_support', 1, false];

        yield 'u5_sf_introducer_support, group 2' => ['u5_sf_introducer_support', 2, false];

        yield 'u5_sf_introducer_support, group 3' => ['u5_sf_introducer_support', 3, false];

        yield 'u5_sf_introducer_support, group 4' => ['u5_sf_introducer_support', 4, false];

        yield 'u5_sf_introducer_support, group 5' => ['u5_sf_introducer_support', 5, false];

        yield 'u5_sf_introducer_support, group 6' => ['u5_sf_introducer_support', 6, true];

        yield 'u5_sf_introducer_support, group 7' => ['u5_sf_introducer_support', 7, false];

        yield 'u6_sf_support, group 1' => ['u6_sf_support', 1, false];

        yield 'u6_sf_support, group 2' => ['u6_sf_support', 2, false];

        yield 'u6_sf_support, group 3' => ['u6_sf_support', 3, false];

        yield 'u6_sf_support, group 4' => ['u6_sf_support', 4, false];

        yield 'u6_sf_support, group 5' => ['u6_sf_support', 5, false];

        yield 'u6_sf_support, group 6' => ['u6_sf_support', 6, true];

        yield 'u6_sf_support, group 7' => ['u6_sf_support', 7, false];

        yield 'u7_sf_introducer2, group 1' => ['u7_sf_introducer2', 1, false];

        yield 'u7_sf_introducer2, group 2' => ['u7_sf_introducer2', 2, false];

        yield 'u7_sf_introducer2, group 3' => ['u7_sf_introducer2', 3, false];

        yield 'u7_sf_introducer2, group 4' => ['u7_sf_introducer2', 4, false];

        yield 'u7_sf_introducer2, group 5' => ['u7_sf_introducer2', 5, false];

        yield 'u7_sf_introducer2, group 6' => ['u7_sf_introducer2', 6, true];

        yield 'u7_sf_introducer2, group 7' => ['u7_sf_introducer2', 7, false];
    }

    #[Test]
    public function it_returns_correct_application_owner_options(): void
    {
        $this
            ->withResourceType('users')
            ->searchWithFilter('[[username~sf,email~sf];user-setting.can-select-app-owner-own=1;active=1]')
            ->assertOk()
            ->assertJsonFragment(['username' => 'u2_sf_gam1'])
            ->assertJsonFragment(['username' => 'u3_sf_gam2'])
            ->assertJsonFragment(['username' => 'u4_sf_introducer1'])
            ->assertJsonFragment(['username' => 'u5_sf_introducer_support'])
            ->assertJsonFragment(['username' => 'u7_sf_introducer2'])
            ->assertJsonMissing(['username' => 'u1_sf_tam1'])
            ->assertJsonMissing(['username' => 'u6_sf_support']);
    }

    #[Test]
    public function it_returns_correct_application_group_options(): void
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
     * This exists only to be able to run create tests for this actor exclusively.
     */
    #[DataProvider('userProvider')]
    #[Test]
    public function it_can_initiate_an_application_flow_for_a_single_applicant_consumer_asset(string $username, int $owningGroup, bool $validGroupOwner): void
    {
        parent::it_can_initiate_an_application_flow_for_a_single_applicant_consumer_asset(...func_get_args());
    }

    protected function actor(): User
    {
        return $this->resolveActor('u5_sf_introducer_support', false);
    }
}
