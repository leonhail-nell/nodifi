<?php

namespace Tests\Feature\Filtering;

use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Loan;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FiltersJsonApiRequests;
use Tests\TenantedTestCase;

/**
 * @group Filtering
 * @group Documentation
 *
 * @see http://<tenant>.<central_domain>/api/docs/v1/filtering
 */
class DocumentationExamplesTest extends TenantedTestCase
{
    use FiltersJsonApiRequests;
    use MakesJsonApiRequests;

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
        $application = factory(Application::class)->create();

        $this
            ->withResourceType('applications')
            ->searchWithFilter("[guid={$application->guid}]")
            ->assertFetchedMany($application);
    }

    /**
     * Filters for people named John Smith.
     *
     * @test
     */
    public function can_filter_for_people_named_john_smith()
    {
        $person = factory(Person::class)->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
        ]);

        $this
            ->withResourceType('people')
            ->searchWithFilter('[first-name=John;last-name=Smith]')
            ->assertFetchedMany($person);

        $this
            ->withResourceType('people')
            ->searchWithFilter('[first-name=Michael;last-name=Dyrynda]')
            ->assertFetchedNone();
    }

    /**
     * Filters for loans with a $55,000 loan amount.
     *
     * @test
     */
    public function can_filter_for_loans_with_given_loan_amount()
    {
        $loan = factory(Loan::class)->create([
            'requested_required_loan_amount' => 55000,
        ]);

        $this
            ->withResourceType('loans')
            ->searchWithFilter('[requested-required-loan-amount=55000]')
            ->assertFetchedMany($loan);

        $this
            ->withResourceType('loans')
            ->searchWithFilter('[requested-required-loan-amount=55001]')
            ->assertFetchedNone();
    }

    /**
     * Filters for applications that are related to users $id.
     *
     * @test
     */
    public function can_filter_for_applications_related_to_user()
    {
        $application = tap(factory(Application::class)->create(), function (Application $application) {
            $application->users()->save(factory(User::class)->make());
        });

        $search = $application->users->first()->getKey();

        $this
            ->withResourceType('applications')
            ->searchWithFilter("[users={$search}]")
            ->assertFetchedMany($application);

        $search--;

        $this
            ->withResourceType('applications')
            ->searchWithFilter("[users={$search}]")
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
        $application = factory(Application::class)->state('owned')->create();

        $search = $application->owner->getKey();

        $this
            ->withResourceType('applications')
            ->searchWithFilter("[owner={$search}]")
            ->assertFetchedMany($application);

        $search--;

        $this
            ->withResourceType('applications')
            ->searchWithFilter("[owner={$search}]")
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
        $assets = factory(Asset::class)->times(2)->create([
            'application_id' => factory(Application::class),
        ]);

        $applications = $assets->pluck('application_id')->all();
        $filter = 'application='.implode(',application=', $applications);

        $this
            ->withResourceType('assets')
            ->searchWithFilter("[{$filter}]")
            ->assertFetchedMany($assets);

        $applications = array_map(fn ($id) => $id -= 2, $applications);
        $filter = 'application='.implode(',application=', $applications);

        $this
            ->withResourceType('assets')
            ->searchWithFilter("[{$filter}]")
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
        $application = factory(Application::class)->create();
        $application->users()->save(factory(User::class)->create([
            'username' => 'bob.dole.1234',
        ]));

        $this
            ->withResourceType('applications')
            ->searchWithFilter('[users.username=bob.dole.1234]')
            ->assertFetchedMany($application);

        $this
            ->withResourceType('applications')
            ->searchWithFilter('[users.username=not.real]')
            ->assertFetchedNone();
    }

    /**
     * Filters for assets that DON'T have an asset value.
     *
     * @test
     */
    public function can_filter_assets_that_do_not_have_a_value()
    {
        $asset = factory(Asset::class)->create([
            'asset_value' => null,
        ]);

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[asset-value=null]')
            ->assertFetchedMany($asset);

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[asset-value!=null]')
            ->assertFetchedNone();
    }

    /**
     * Filters for assets that have an asset value.
     *
     * @test
     */
    public function can_filter_assets_that_have_a_value()
    {
        $asset = factory(Asset::class)->create([
            'asset_value' => 55000,
        ]);

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[asset-value!=null]')
            ->assertFetchedMany($asset);

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[asset-value=null]')
            ->assertFetchedNone();
    }

    /**
     * Filters for assets that have an asset value of either 5000, 6500, or 8000.
     *
     * @test
     */
    public function can_filter_assets_that_have_one_or_more_values()
    {
        $assets = factory(Asset::class)->createMany([
            ['asset_value' => 5000],
            ['asset_value' => 6500],
            ['asset_value' => 8000],
        ]);

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[asset-value=5000,asset-value=6500,asset-value=8000]')
            ->assertFetchedMany($assets);

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[asset-value=4000,asset-value=5500,asset-value=9000]')
            ->assertFetchedNone();
    }

    /**
     * Filters for assets that have a value greater than 5000.
     *
     * @test
     */
    public function can_filter_assets_greater_than_a_value()
    {
        $assets = factory(Asset::class)->createMany([
            ['asset_value' => 5001],
            ['asset_value' => 5002],
            ['asset_value' => 5003],
        ]);

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[asset-value>5000]')
            ->assertFetchedMany($assets);

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[asset-value>5003]')
            ->assertFetchedNone();
    }

    /**
     * Filters for assets that have an asset value of less than equal 8000.
     *
     * @test
     */
    public function can_filter_assets_less_than_or_equal_to_a_value()
    {
        $assets = factory(Asset::class)->createMany([
            ['asset_value' => 6000],
            ['asset_value' => 7000],
            ['asset_value' => 8000],
        ]);

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[asset-value<=8000]')
            ->assertFetchedMany($assets);

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[asset-value<=6000]')
            ->assertFetchedMany($assets->first());

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[asset-value<=5999]')
            ->assertFetchedNone();
    }

    /**
     * Filters for assets that have an asset value of greater than 5000 AND less than equal 8000.
     *
     * @test
     */
    public function can_filter_assets_greater_than_and_less_than_or_equal_to_a_value()
    {
        $missing = factory(Asset::class)->createMany([
            ['asset_value' => 5000],
            ['asset_value' => 8001],
        ]);

        $found = factory(Asset::class)->createMany([
            ['asset_value' => 5001],
            ['asset_value' => 6000],
            ['asset_value' => 8000],
        ]);

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[asset-value>5000;asset-value<=8000]')
            ->assertFetchedMany($found);

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[asset-value>0;asset-value<=5000]')
            ->assertFetchedMany($missing->first());
    }

    /**
     * Filters for occupancies that have a start date later than 2020-01-01.
     *
     * @test
     */
    public function can_filter_occupancies_for_start_date_later_than_value()
    {
        $missing = factory(Occupancy::class)->create(['start_date' => '2020-01-01']);

        $occupancies = factory(Occupancy::class)->createMany([
            ['start_date' => '2020-01-02'],
            ['start_date' => '2020-01-03'],
            ['start_date' => '2020-01-04'],
        ]);

        $this
            ->withResourceType('occupancies')
            ->searchWithFilter('[start-date>2020-01-01]')
            ->assertFetchedMany($occupancies);

        $this
            ->withResourceType('occupancies')
            ->searchWithFilter('[start-date>2019-12-31]')
            ->assertFetchedMany($occupancies->push($missing));
    }

    /**
     * Filters for occupancies that have a start date later than 2020-02-29
     * AND without an end date AND residential category that IS NOT Renting.
     *
     * @test
     */
    public function can_filter_occupancies_with_complex_boolean_logic()
    {
        // Will be missing because end_date will not be null
        factory(Occupancy::class)->states('owner-occupied', 'previous')->create([
            'start_date' => '2020-03-01',
        ]);

        // Will be missing because residential category will be Renting
        factory(Occupancy::class)->states('renting-agent', 'current')->create([
            'start_date' => '2020-03-01',
        ]);

        // Will be missing because start_date is less than filter
        factory(Occupancy::class)->states('owner-occupied', 'current')->create([
            'start_date' => '2020-02-29',
        ]);

        $occupancies = factory(Occupancy::class)->states('owner-occupied', 'current')->createMany([
            ['start_date' => '2020-03-01'],
            ['start_date' => '2020-04-01'],
            ['start_date' => '2020-05-01'],
        ]);

        $this
            ->withResourceType('occupancies')
            ->searchWithFilter('[start-date>2020-02-29;end-date=null;residential-category!=Renting]')
            ->assertFetchedMany($occupancies);
    }

    /**
     * Filters for users whose emails are LIKE gmail (e.g. their value contains the substring "gmail").
     *
     * @test
     */
    public function can_filter_for_partial_user_email()
    {
        $positive = factory(User::class)->create([
            'email' => 'michael.dyrynda@positivegroup.com.au',
        ]);

        $gmail = factory(User::class)->create([
            'email' => 'michael.dyrynda@gmail.com',
        ]);

        $this
            ->withResourceType('users')
            ->searchWithFilter('[email~gmail]')
            ->assertFetchedMany($gmail);

        $this
            ->withResourceType('users')
            ->searchWithFilter('[email~positive]')
            ->assertFetchedMany($positive);

        $this
            ->withResourceType('users')
            ->searchWithFilter('[email~dyrynda]')
            ->assertFetchedMany(collect([$positive, $gmail]));
    }

    /**
     * Filters for people where credit-status is LIKE Infringements and first-name is LIKE John.
     *
     * @test
     */
    public function can_filter_people_by_credit_status_and_first_name()
    {
        // Won't be found because credit status is not like Infringements
        factory(Person::class)->state('unsure-credit')->create([
            'first_name' => 'John',
        ]);

        // Won't be found because first name is not like John
        factory(Person::class)->state('paid-infringements')->create([
            'first_name' => 'Michael',
        ]);

        $infringements = factory(Person::class)->state('paid-infringements')->create([
            'first_name' => 'John',
        ]);

        $this
            ->withResourceType('people')
            ->searchWithFilter('[credit-status~Infringements;first-name~John]')
            ->assertFetchedMany($infringements);
    }

    /**
     * Filters for applications with related records with the id of $a or $b OR applications WITHOUT assets.
     *
     * @test
     */
    public function can_filter_applications_by_asset_id()
    {
        // Won't be found because we're not looking for this asset, and the application will have assets
        tap(factory(Application::class)->create(), function (Application $application) {
            $application->assets()->save(factory(Asset::class)->make());
        });

        /** @var \App\Models\Application\Application $firstApplication */
        $firstApplication = factory(Application::class)->create();
        $firstAssetId = $firstApplication->assets()->save(factory(Asset::class)->make())->getKey();

        /** @var \App\Models\Application\Application $secondApplication */
        $secondApplication = factory(Application::class)->create();
        $secondAssetId = $secondApplication->assets()->save(factory(Asset::class)->make())->getKey();

        /** @var \App\Models\Application\Application $first */
        $thirdApplication = factory(Application::class)->create();

        $this
            ->withResourceType('applications')
            ->searchWithFilter("[assets=null,assets={$firstAssetId},assets={$secondAssetId}]")
            ->assertFetchedMany(collect([$firstApplication, $secondApplication, $thirdApplication]));
    }

    /**
     * Filters for assets that either have an asset value of greater than 5000 and less than equal 8000
     * OR a financial institution of AdelaideBank and which asset value's not null.
     *
     * @test
     */
    public function can_filter_by_complex_asset_filter()
    {
        // Won't be found because asset value is too low
        factory(Asset::class)->create(['asset_value' => 5000]);

        // Won't be found because asset value is too high
        factory(Asset::class)->create(['asset_value' => 8001]);

        // Won't be found because institution is not Adelaide Bank
        factory(Asset::class)->create([
            'financial_institution' => 'Westpac',
            'asset_value' => 5000,
        ]);

        // Won't be found because asset value is null
        factory(Asset::class)->create([
            'financial_institution' => 'AdelaideBank',
            'asset_value' => null,
        ]);

        // Won't be found because financial institution is not AdelaideBank
        factory(Asset::class)->create([
            'financial_institution' => 'Westpac',
            'asset_value' => 5000,
        ]);

        $assets = factory(Asset::class)->createMany([
            ['asset_value' => 5001],
            ['asset_value' => 8000],
            ['asset_value' => 5001, 'financial_institution' => 'AdelaideBank'],
            ['asset_value' => 4999, 'financial_institution' => 'AdelaideBank'],
            ['asset_value' => 10000, 'financial_institution' => 'AdelaideBank'],
        ]);

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[[asset-value>5000;asset-value<=8000],[financial-institution=AdelaideBank;asset-value!=null]]')
            ->assertFetchedMany($assets);
    }

    /**
     * Same logic as the one above but retrieves the applications with the asset filter.
     *
     * @test
     */
    public function can_filter_applications_by_complex_asset_filter()
    {
        // Won't be found because asset value is too low
        factory(Asset::class)->state('with-application')->create(['asset_value' => 5000]);

        // Won't be found because asset value is too high
        factory(Asset::class)->state('with-application')->create(['asset_value' => 8001]);

        // Won't be found because institution is not Adelaide Bank
        factory(Asset::class)->state('with-application')->create([
            'financial_institution' => 'Westpac',
            'asset_value' => 5000,
        ]);

        // Won't be found because asset value is null
        factory(Asset::class)->state('with-application')->create([
            'financial_institution' => 'AdelaideBank',
            'asset_value' => null,
        ]);

        // Won't be found because financial institution is not AdelaideBank
        factory(Asset::class)->state('with-application')->create([
            'financial_institution' => 'Westpac',
            'asset_value' => 5000,
        ]);

        $applications = collect();

        factory(Asset::class)->state('with-application')->createMany([
            ['asset_value' => 5001],
            ['asset_value' => 8000],
            ['asset_value' => 5001, 'financial_institution' => 'AdelaideBank'],
            ['asset_value' => 4999, 'financial_institution' => 'AdelaideBank'],
            ['asset_value' => 10000, 'financial_institution' => 'AdelaideBank'],
        ])->each(function (Asset $asset) use ($applications) {
            $applications->push($asset->application);
        });

        $this
            ->withResourceType('applications')
            ->searchWithFilter('[[assets.asset-value>5000;assets.asset-value<=8000],[assets.financial-institution=AdelaideBank;assets.asset-value!=null]]')
            ->assertFetchedMany($applications);
    }
}
