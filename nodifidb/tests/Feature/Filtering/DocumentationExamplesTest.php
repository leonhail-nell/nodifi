<?php

namespace Tests\Feature\Filtering;

use App\Models\Application\Application;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\FiltersJsonApiRequests;
use Tests\TenantedTestCase;

/**
 * @group Filtering
 * @group Documentation
 * @see http://<tenant>.<central_domain>/api/docs/v1/filtering
 */
class DocumentationExamplesTest extends TenantedTestCase
{
    use MakesJsonApiRequests;
    use FiltersJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /**
     * Filters applications by guid.
     *
     * @test
     */
    public function can_filter_applications_by_guid()
    {
        $application = FactoryHelpers::factory('applications')->create();

        $this
            ->withResourceType('applications')
            ->searchWithFilter("[guid={$application->guid}]")
            ->assertOk()
            ->assertFetchedMany($application);
    }

    /**
     * Filters for people named John Smith.
     *
     * @test
     */
    public function can_filter_for_people_named_john_smith()
    {
        $person = FactoryHelpers::factory('people')->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
        ]);

        $this
            ->withResourceType('people')
            ->searchWithFilter('[first-name=John;last-name=Smith]')
            ->assertOk()
            ->assertFetchedMany($person);

        $this
            ->withResourceType('people')
            ->searchWithFilter('[first-name=Michael;last-name=Dyrynda]')
            ->assertOk()
            ->assertFetchedNone();
    }

    /**
     * Filters for loans with a $55,000 loan amount.
     *
     * @test
     */
    public function can_filter_for_loans_with_given_loan_amount()
    {
        $loan = FactoryHelpers::factory('loans')->create([
            'lead_loan_amount' => 55000,
        ]);

        $this
            ->withResourceType('loans')
            ->searchWithFilter('[lead-loan-amount=55000]')
            ->assertOk()
            ->assertFetchedMany($loan);

        $this
            ->withResourceType('loans')
            ->searchWithFilter('[lead-loan-amount=55001]')
            ->assertOk()
            ->assertFetchedNone();
    }

    /**
     * Filters for applications that are related to users $id.
     *
     * @test
     */
    public function can_filter_for_applications_related_to_user()
    {
        $application = tap(FactoryHelpers::factory('applications')->create(), function (Application $application) {
            $application->users()->save(FactoryHelpers::factory('users')->make());
        });

        $search = $application->users->first()->getKey();

        $this
            ->withResourceType('applications')
            ->searchWithFilter("[users={$search}]")
            ->assertOk()
            ->assertFetchedMany($application);

        $search--;

        $this
            ->withResourceType('applications')
            ->searchWithFilter("[users={$search}]")
            ->assertOk()
            ->assertFetchedNone();
    }

    /**
     * Filters for applications whose owner is the user's $id. Note that owner is the name of the
     * relationship on the applications resource, as opposed to being the related resource, users.
     *
     * @test
     */
    public function can_filter_for_an_application_by_owner()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('owned')->create();

        $search = $application->owner->getKey();

        $this
            ->withResourceType('applications')
            ->searchWithFilter("[owner={$search}]")
            ->assertOk()
            ->assertFetchedMany($application);

        $search--;

        $this
            ->withResourceType('applications')
            ->searchWithFilter("[owner={$search}]")
            ->assertOk()
            ->assertFetchedNone();
    }

    /**
     * Filters for assets that belong to application by given $id values. Note that application is the name
     * of the relationship on the assets resource, as opposed to being the related resource, applications.
     *
     * @test
     */
    public function can_filter_for_assets_belonging_to_an_application()
    {
        $assets = FactoryHelpers::factory('assets')->times(2)->create([
            'application_id' => FactoryHelpers::factory('applications'),
        ]);

        $applications = $assets->pluck('application_id')->all();
        $filter = 'application='.join(',application=', $applications);

        $this
            ->withResourceType('assets')
            ->searchWithFilter("[{$filter}]")
            ->assertOk()
            ->assertFetchedMany($assets);

        $applications = array_map(fn ($id) => $id -= 2, $applications);
        $filter = 'application='.join(',application=', $applications);

        $this
            ->withResourceType('assets')
            ->searchWithFilter("[{$filter}]")
            ->assertOk()
            ->assertFetchedNone();
    }

    /**
     * Filters for applications that belong to a user with the given username.
     *
     * @test
     */
    public function can_filter_applications_by_username()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();
        $application->users()->save(FactoryHelpers::factory('users')->create([
            'username' => 'bob.dole.1234',
        ]));

        $this
            ->withResourceType('applications')
            ->searchWithFilter('[users.username=bob.dole.1234]')
            ->assertOk()
            ->assertFetchedMany($application);

        $this
            ->withResourceType('applications')
            ->searchWithFilter('[users.username=not.real]')
            ->assertOk()
            ->assertFetchedNone();
    }
}
