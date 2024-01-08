<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Pages;

use App\Models\Application\Application;
use App\Models\Application\Lead;
use Database\Seeders\Tests\TickFlickTestSeeder;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

/**
 * @group Quotes
 */
class TickFlickControllerTest extends TenantedTestCase
{
    /** @var class-string[] */
    protected array $seeders = [
        TickFlickTestSeeder::class,
    ];

    public function setUp(): void
    {
        parent::setUp();
    }

    /** @test */
    public function it_returns_ok_response()
    {
        $this
            ->actingAs($this->resolveActor('tickflick-2'))
            ->get(route('inertia.tickflick.index'))
            ->assertOk();
    }

    /** @test */
    public function it_returns_false_success_on_initial_load()
    {
        $this
            ->actingAs($this->resolveActor('tickflick-2'))
            ->get(route('inertia.tickflick.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('TickFlickPage')
                ->where('success', false)
            );
    }

    /** @test */
    public function it_fails_with_bad_request()
    {
        $user = $this->resolveActor('tickflick-2');

        $this
            ->actingAs($user)
            ->from(route('inertia.tickflick.index'))
            ->followingRedirects()
            ->post(route('inertia.tickflick.store'), [
                'group_id' => '1',
                'owner_user_id' => $user->id,
            ])
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('TickFlickPage')
            )
            ->assertInertiaHasErrors(
                'loan_type',
                'application_type',
                'finance_for_business_purposes',
                'person_1_first_name',
                'person_1_last_name',
                'person_1_email',
                'person_1_mobile',
                'notes',
            );

        $this->assertDatabaseCount(Application::class, 0);
        $this->assertDatabaseCount(Lead::class, 0);
    }

    /** @test */
    public function it_creates_application_and_lead()
    {
        $user = $this->resolveActor('tickflick-2');

        $this
            ->actingAs($user)
            ->from(route('inertia.tickflick.index'))
            ->followingRedirects()
            ->post(route('inertia.tickflick.store'), [
                'group_id' => $user->groups->first()->id,
                'owner_user_id' => $user->id,
                'loan_type' => 'unsecured',
                'application_type' => 'consumer',
                'finance_for_business_purposes' => 'No',
                'person_1_first_name' => 'Basil',
                'person_1_last_name' => 'Fawlty',
                'person_1_email' => 'a@a.com',
                'person_1_mobile' => '0400000000',
                'notes' => str_pad('', 100, 'z'),
            ]);

        $this->assertDatabaseCount(Application::class, 1);
        $this->assertDatabaseCount(Lead::class, 1);

        $this->assertDatabaseHas(Application::class, [
            'owner_user_id' => $user->id,
        ]);

        $this->assertTrue($user->ownedApplications()->whereHas('leads', fn ($query) => $query->where([
            'person_1_first_name' => 'Basil',
            'person_1_last_name' => 'Fawlty',
        ]))->exists());
    }

    /** @test */
    public function it_passes_when_authorised_user_creates_tick_flick_for_themselves()
    {
        $user = $this->resolveActor('tickflick-2');

        $this
            ->actingAs($user)
            ->from(route('inertia.tickflick.index'))
            ->followingRedirects()
            ->post(route('inertia.tickflick.store'), [
                'group_id' => $user->groups->first()->id,
                'owner_user_id' => $user->id,
                'loan_type' => 'unsecured',
                'application_type' => 'consumer',
                'finance_for_business_purposes' => 'No',
                'person_1_first_name' => 'Basil',
                'person_1_last_name' => 'Fawlty',
                'person_1_email' => 'a@a.com',
                'person_1_mobile' => '0400000000',
                'notes' => str_pad('', 100, 'z'),
            ])
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('TickFlickPage')
                ->where('success', true)
            );

        $this->assertDatabaseCount(Application::class, 1);
        $this->assertDatabaseCount(Lead::class, 1);
    }

    /** @test */
    public function it_fails_when_unauthorised_user_creates_tick_flick_for_themselves()
    {
        $user = $this->resolveActor('tickflick-1');

        $this
            ->actingAs($user)
            ->from(route('inertia.tickflick.index'))
            ->followingRedirects()
            ->post(route('inertia.tickflick.store'), [
                'group_id' => $user->groups->first()->id,
                'owner_user_id' => $user->id,
                'loan_type' => 'unsecured',
                'application_type' => 'consumer',
                'finance_for_business_purposes' => 'No',
                'person_1_first_name' => 'Basil',
                'person_1_last_name' => 'Fawlty',
                'person_1_email' => 'a@a.com',
                'person_1_mobile' => '0400000000',
                'notes' => str_pad('', 100, 'z'),
            ])
            ->assertForbidden();

        $this->assertDatabaseCount(Application::class, 0);
        $this->assertDatabaseCount(Lead::class, 0);
    }

    /** @test */
    public function it_passes_when_authorised_user_creates_tick_flick_for_another_user()
    {
        $user = $this->resolveActor('tickflick-3');

        $this
            ->actingAs($user)
            ->from(route('inertia.tickflick.index'))
            ->followingRedirects()
            ->post(route('inertia.tickflick.store'), [
                'group_id' => $user->groups->first()->id,
                'owner_user_id' => '2',
                'loan_type' => 'unsecured',
                'application_type' => 'consumer',
                'finance_for_business_purposes' => 'No',
                'person_1_first_name' => 'Basil',
                'person_1_last_name' => 'Fawlty',
                'person_1_email' => 'a@a.com',
                'person_1_mobile' => '0400000000',
                'notes' => str_pad('', 100, 'z'),
            ])
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('TickFlickPage')
                ->where('success', true)
            );

        $this->assertDatabaseCount(Application::class, 1);
        $this->assertDatabaseCount(Lead::class, 1);
    }

    /** @test */
    public function it_fails_when_unauthorised_user_creates_tick_flick_for_another_user()
    {
        $user = $this->resolveActor('tickflick-1');
        $user->userSetting->update(['can_submit_app_others' => 0]);

        $this
            ->actingAs($user)
            ->from(route('inertia.tickflick.index'))
            ->followingRedirects()
            ->post(route('inertia.tickflick.store'), [
                'group_id' => $user->groups->first()->id,
                'owner_user_id' => '2',
                'loan_type' => 'unsecured',
                'application_type' => 'consumer',
                'finance_for_business_purposes' => 'No',
                'person_1_first_name' => 'Basil',
                'person_1_last_name' => 'Fawlty',
                'person_1_email' => 'a@a.com',
                'person_1_mobile' => '0400000000',
                'notes' => str_pad('', 100, 'z'),
            ])
            ->assertForbidden();

        $this->assertDatabaseCount(Application::class, 0);
        $this->assertDatabaseCount(Lead::class, 0);
    }

    /** @test */
    public function it_fails_when_user_creates_for_inaccessible_group()
    {
        $user = $this->resolveActor('tickflick-4');

        $this
            ->actingAs($user)
            ->from(route('inertia.tickflick.index'))
            ->followingRedirects()
            ->post(route('inertia.tickflick.store'), [
                'group_id' => '1',
                'owner_user_id' => $user->id,
                'loan_type' => 'unsecured',
                'application_type' => 'consumer',
                'finance_for_business_purposes' => 'No',
                'person_1_first_name' => 'Basil',
                'person_1_last_name' => 'Fawlty',
                'person_1_email' => 'a@a.com',
                'person_1_mobile' => '0400000000',
                'notes' => str_pad('', 100, 'z'),
            ])
            ->assertForbidden();

        $this->assertDatabaseCount(Application::class, 0);
        $this->assertDatabaseCount(Lead::class, 0);
    }

    /** @test */
    public function it_returns_403_when_feature_not_enabled()
    {
        $user = $this->resolveActor('tickflick-5');

        $this
            ->actingAs($user)
            ->get(route('inertia.tickflick.index'))
            ->assertForbidden();

        $this->assertDatabaseCount(Application::class, 0);
        $this->assertDatabaseCount(Lead::class, 0);
    }

    /** @test */
    public function it_returns_403_for_store_when_feature_not_enabled()
    {
        $user = $this->resolveActor('tickflick-5');

        $this
            ->actingAs($user)
            ->post(route('inertia.tickflick.store'), [
                'group_id' => $user->groups->first()->id,
                'owner_user_id' => $user->id,
                'loan_type' => 'unsecured',
                'application_type' => 'consumer',
                'finance_for_business_purposes' => 'No',
                'person_1_first_name' => 'Basil',
                'person_1_last_name' => 'Fawlty',
                'person_1_email' => 'a@a.com',
                'person_1_mobile' => '0400000000',
                'notes' => str_pad('', 100, 'z'),
            ]);

        $this->assertDatabaseCount(Application::class, 0);
        $this->assertDatabaseCount(Lead::class, 0);
    }
}
