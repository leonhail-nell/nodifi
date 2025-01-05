<?php

namespace Tests\Feature\Initialisers;

use App\Box\Jobs\CreateFoldersForApplication;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Nodifi\Initialisers\ConsumerIndividual;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Bus;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

class ConsumerIndividualTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;

    /** @test */
    public function it_can_initialise_a_new_consumer_individual_application(): void
    {
        Bus::fake([
            CreateFoldersForApplication::class,
        ]);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->ungrouped()->create();

        $application = ConsumerIndividual::make($application)->handle();

        $this->assertTrue($application->relationLoaded('calculation'));
        $this->assertTrue($application->relationLoaded('loan'));
        $this->assertTrue($application->relationLoaded('assisterSubmissions'));
        $this->assertTrue($application->relationLoaded('people'));
        $this->assertTrue($application->relationLoaded('occupancies'));
        $this->assertTrue($application->relationLoaded('group'));

        $this->assertNull($application->owner);
        $this->assertNull($application->group);
        $this->assertTrue($application->users->isEmpty());
        $this->assertSame(1, $application->people->count());
        $this->assertTrue($application->primaryApplicant()->exists());

        $this->assertTrue($application->has('calculation')->exists());
        $this->assertTrue($application->has('loan')->exists());
    }

    /** @test */
    public function it_can_specify_primary_applicant_details_when_intialising_an_application(): void
    {
        Bus::fake([
            CreateFoldersForApplication::class,
        ]);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

        ConsumerIndividual::make($application)->withApplicant([
            'first_name' => 'Michael',
            'last_name' => 'Dyrynda',
            'date_of_birth' => '1987-06-03',
        ])->handle();

        tap($application->primaryApplicant(), function (Person $person) {
            $this->assertEquals('Michael', $person->first_name);
            $this->assertEquals('Dyrynda', $person->last_name);
            $this->assertEquals('1987-06-03', $person->date_of_birth->toDateString());
        });
    }

    /** @test */
    public function it_can_specify_loan_details_when_initialising_an_application(): void
    {
        Bus::fake([
            CreateFoldersForApplication::class,
        ]);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

        ConsumerIndividual::make($application)->withLoan([
            'loan_type' => 'Asset Finance',
            'requested_required_loan_amount' => 65765,
        ])->handle();

        $this->assertEquals('Asset Finance', $application->loan->loan_type);
        $this->assertEquals(65765, $application->loan->requested_required_loan_amount);
    }

    /** @test */
    public function it_can_specify_sub_details_when_initialising_an_application(): void
    {
        Bus::fake([
            CreateFoldersForApplication::class,
        ]);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

        ConsumerIndividual::make($application)->withAssisterSub([
            'active' => 1,
            'external_data' => [
                'sf-opportunity' => 'the-sf-opportunity',
            ],
        ])->handle();

        $this->assertEquals('the-sf-opportunity', data_get($application->assisterSubmissions->first()->external_data, 'sf-opportunity'));
    }

    /** @test */
    public function it_can_specify_current_occupancy_details_when_initialising_an_application(): void
    {
        Bus::fake([
            CreateFoldersForApplication::class,
        ]);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

        /** @var \App\Models\Application\Application $application */
        $application = ConsumerIndividual::make($application)->withCurrentOccupancy([
            'street_name' => 'Marion Road',
            'suburb' => 'Netley',
            'state' => 'South Australia',
            'postcode' => '5037',
            'country' => 'Australia',
        ])->handle();

        /** @var \App\Models\Application\Occupancy $occupancy */
        $occupancy = $application->occupancies->filter->isCurrent()->first();

        $this->assertTrue($application->primaryApplicant()->is($occupancy->person));

        $this->assertEquals('Marion Road', $occupancy->address->street_name);
        $this->assertEquals('Netley', $occupancy->address->suburb);
        $this->assertEquals('South Australia', $occupancy->address->state);
        $this->assertEquals('5037', $occupancy->address->postcode);
        $this->assertEquals('Australia', $occupancy->address->country);
    }

    /** @test */
    public function it_associates_the_request_user_if_set(): void
    {
        Bus::fake([
            CreateFoldersForApplication::class,
        ]);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

        Auth::login($user = $this->resolveActor('admin'));

        ConsumerIndividual::make($application)->handle();

        $this->assertTrue($application->owner->is($user));
        $this->assertTrue($application->users()->where('user_id', $user->id)->exists());
    }

    /** @test */
    public function it_can_associate_an_application_with_a_group(): void
    {
        Bus::fake([
            CreateFoldersForApplication::class,
        ]);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->ungrouped()->create();

        Auth::login($user = $this->resolveActor('user'));

        ConsumerIndividual::make($application)
            ->withGroup($group = $user->groups->first())
            ->handle();

        $this->assertTrue($application->group->is($group));
    }

    /** @test */
    public function it_accounts_for_missing_group(): void
    {
        Bus::fake([
            CreateFoldersForApplication::class,
        ]);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->ungrouped()->create();

        Auth::login($this->resolveActor('user'));

        ConsumerIndividual::make($application)
            ->withGroup(null)
            ->handle();

        $this->assertNull($application->group);
    }

    /** @test */
    public function it_prevents_using_groups_that_cannot_own_applications(): void
    {
        Bus::fake([
            CreateFoldersForApplication::class,
        ]);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->ungrouped()->create();

        /** @var \App\Models\Application\Group $group */
        $group = Group::factory()->cannotOwnApplications()->create();

        Auth::login($this->resolveActor('user'));

        ConsumerIndividual::make($application)
            ->withGroup($group)
            ->handle();

        $this->assertNull($application->group);
    }
}
