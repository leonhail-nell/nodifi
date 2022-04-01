<?php

namespace Tests\Feature\Filtering;

use App\Models\Application\Application;
use App\Models\Application\Asset;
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

    /**
     * Filters for assets that DON'T have an asset value.
     *
     * @test
     */
    public function can_filter_assets_that_do_not_have_a_value()
    {
        $asset = FactoryHelpers::factory('assets')->create([
            'asset_value' => null,
        ]);

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[asset-value=null]')
            ->assertOk()
            ->assertFetchedMany($asset);

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[asset-value!=null]')
            ->assertOk()
            ->assertFetchedNone();
    }

    /**
     * Filters for assets that have an asset value.
     *
     * @test
     */
    public function can_filter_assets_that_have_a_value()
    {
        $asset = FactoryHelpers::factory('assets')->create([
            'asset_value' => 55000,
        ]);

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[asset-value!=null]')
            ->assertOk()
            ->assertFetchedMany($asset);

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[asset-value=null]')
            ->assertOk()
            ->assertFetchedNone();
    }

    /**
     * Filters for assets that have an asset value of either 5000, 6500, or 8000.
     *
     * @test
     */
    public function can_filter_assets_that_have_one_or_more_values()
    {
        $assets = FactoryHelpers::factory('assets')->createMany([
            ['asset_value' => 5000],
            ['asset_value' => 6500],
            ['asset_value' => 8000],
        ]);

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[asset-value=5000,asset-value=6500,asset-value=8000]')
            ->assertOk()
            ->assertFetchedMany($assets);

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[asset-value=4000,asset-value=5500,asset-value=9000]')
            ->assertOk()
            ->assertFetchedNone();
    }

    /**
     * Filters for assets that have a value greater than 5000.
     *
     * @test
     */
    public function can_filter_assets_greater_than_a_value()
    {
        $assets = FactoryHelpers::factory('assets')->createMany([
            ['asset_value' => 5001],
            ['asset_value' => 5002],
            ['asset_value' => 5003],
        ]);

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[asset-value>5000]')
            ->assertOk()
            ->assertFetchedMany($assets);

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[asset-value>5003]')
            ->assertOk()
            ->assertFetchedNone();
    }

    /**
     * Filters for assets that have an asset value of less than equal 8000.
     *
     * @test
     */
    public function can_filter_assets_less_than_or_equal_to_a_value()
    {
        $assets = FactoryHelpers::factory('assets')->createMany([
            ['asset_value' => 6000],
            ['asset_value' => 7000],
            ['asset_value' => 8000],
        ]);

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[asset-value<=8000]')
            ->assertOk()
            ->assertFetchedMany($assets);

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[asset-value<=6000]')
            ->assertOk()
            ->assertFetchedMany($assets->first());

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[asset-value<=5999]')
            ->assertOk()
            ->assertFetchedNone();
    }

    /**
     * Filters for assets that have an asset value of greater than 5000 AND less than equal 8000.
     *
     * @test
     */
    public function can_filter_assets_greater_than_and_less_than_or_equal_to_a_value()
    {
        $missing = FactoryHelpers::factory('assets')->createMany([
            ['asset_value' => 5000],
            ['asset_value' => 8001],
        ]);

        $found = FactoryHelpers::factory('assets')->createMany([
            ['asset_value' => 5001],
            ['asset_value' => 6000],
            ['asset_value' => 8000],
        ]);

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[asset-value>5000;asset-value<=8000]')
            ->assertOk()
            ->assertFetchedMany($found);

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[asset-value>0;asset-value<=5000]')
            ->assertOk()
            ->assertFetchedMany($missing->first());
    }

    /**
     * Filters for occupancies that have a start date later than 2020-01-01.
     *
     * @test
     */
    public function can_filter_occupancies_for_start_date_later_than_value()
    {
        $missing = FactoryHelpers::factory('occupancies')->create(['start_date' => '2020-01-01']);

        $occupancies = FactoryHelpers::factory('occupancies')->createMany([
            ['start_date' => '2020-01-02'],
            ['start_date' => '2020-01-03'],
            ['start_date' => '2020-01-04'],
        ]);

        $this
            ->withResourceType('occupancies')
            ->searchWithFilter('[start-date>2020-01-01]')
            ->assertOk()
            ->assertFetchedMany($occupancies);

        $this
            ->withResourceType('occupancies')
            ->searchWithFilter('[start-date>2019-12-31]')
            ->assertOk()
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
        FactoryHelpers::factory('occupancies')->states('owner-occupied', 'previous')->create([
            'start_date' => '2020-03-01',
        ]);

        // Will be missing because residential category will be Renting
        FactoryHelpers::factory('occupancies')->states('renting-agent', 'current')->create([
            'start_date' => '2020-03-01',
        ]);

        // Will be missing because start_date is less than filter
        FactoryHelpers::factory('occupancies')->states('owner-occupied', 'current')->create([
            'start_date' => '2020-02-29',
        ]);

        $occupancies = FactoryHelpers::factory('occupancies')->states('owner-occupied', 'current')->createMany([
            ['start_date' => '2020-03-01'],
            ['start_date' => '2020-04-01'],
            ['start_date' => '2020-05-01'],
        ]);

        $this
            ->withResourceType('occupancies')
            ->searchWithFilter('[start-date>2020-02-29;end-date=null;residential-category!=Renting]')
            ->assertOk()
            ->assertFetchedMany($occupancies);
    }

    /**
     * Filters for users whose emails are LIKE gmail (e.g. their value contains the substring "gmail").
     *
     * @test
     */
    public function can_filter_for_partial_user_email()
    {
        $positive = FactoryHelpers::factory('users')->create([
            'email' => 'michael.dyrynda@positivegroup.com.au',
        ]);

        $gmail = FactoryHelpers::factory('users')->create([
            'email' => 'michael.dyrynda@gmail.com',
        ]);

        $this
            ->withResourceType('users')
            ->searchWithFilter('[email~gmail]')
            ->assertOk()
            ->assertFetchedMany($gmail);

        $this
            ->withResourceType('users')
            ->searchWithFilter('[email~positive]')
            ->assertOk()
            ->assertFetchedMany($positive);

        $this
            ->withResourceType('users')
            ->searchWithFilter('[email~dyrynda]')
            ->assertOk()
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
        FactoryHelpers::factory('people')->state('unsure-credit')->create([
            'first_name' => 'John',
        ]);

        // Won't be found because first name is not like John
        FactoryHelpers::factory('people')->state('paid-infringements')->create([
            'first_name' => 'Michael',
        ]);

        $infringements = FactoryHelpers::factory('people')->state('paid-infringements')->create([
            'first_name' => 'John',
        ]);

        $this
            ->withResourceType('people')
            ->searchWithFilter('[credit-status~Infringements;first-name~John]')
            ->assertOk()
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
        tap(FactoryHelpers::factory('applications')->create(), function (Application $application) {
            $application->assets()->save(FactoryHelpers::factory('assets')->make());
        });

        /** @var \App\Models\Application\Application $firstApplication */
        $firstApplication = FactoryHelpers::factory('applications')->create();
        $firstAssetId = $firstApplication->assets()->save(FactoryHelpers::factory('assets')->make())->getKey();

        /** @var \App\Models\Application\Application $secondApplication */
        $secondApplication = FactoryHelpers::factory('applications')->create();
        $secondAssetId = $secondApplication->assets()->save(FactoryHelpers::factory('assets')->make())->getKey();

        /** @var \App\Models\Application\Application $first */
        $thirdApplication = FactoryHelpers::factory('applications')->create();

        $this
            ->withResourceType('applications')
            ->searchWithFilter("[assets=null,assets={$firstAssetId},assets={$secondAssetId}]")
            ->assertOk()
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
        FactoryHelpers::factory('assets')->create(['asset_value' => 5000]);

        // Won't be found because asset value is too high
        FactoryHelpers::factory('assets')->create(['asset_value' => 8001]);

        // Won't be found because institution is not Adelaide Bank
        FactoryHelpers::factory('assets')->create(['financial_institution' => 'Westpac']);

        // Won't be found because asset value is null
        FactoryHelpers::factory('assets')->create([
            'financial_institution' => 'AdelaideBank',
            'asset_value' => null,
        ]);

        // Won't be found because financial institution is not AdelaideBank
        FactoryHelpers::factory('assets')->create([
            'financial_institution' => 'Westpac',
            'asset_value' => 5000,
        ]);

        $assets = FactoryHelpers::factory('assets')->createMany([
            ['asset_value' => 5001],
            ['asset_value' => 8000],
            ['asset_value' => 5001, 'financial_institution' => 'AdelaideBank'],
            ['asset_value' => 4999, 'financial_institution' => 'AdelaideBank'],
            ['asset_value' => 10000, 'financial_institution' => 'AdelaideBank'],
        ]);

        $this
            ->withResourceType('assets')
            ->searchWithFilter('[[asset-value>5000;asset-value<=8000],[financial-institution=AdelaideBank;asset-value!=null]]')
            ->assertOk()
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
        FactoryHelpers::factory('assets')->state('with-application')->create(['asset_value' => 5000]);

        // Won't be found because asset value is too high
        FactoryHelpers::factory('assets')->state('with-application')->create(['asset_value' => 8001]);

        // Won't be found because institution is not Adelaide Bank
        FactoryHelpers::factory('assets')->state('with-application')->create(['financial_institution' => 'Westpac']);

        // Won't be found because asset value is null
        FactoryHelpers::factory('assets')->state('with-application')->create([
            'financial_institution' => 'AdelaideBank',
            'asset_value' => null,
        ]);

        // Won't be found because financial institution is not AdelaideBank
        FactoryHelpers::factory('assets')->state('with-application')->create([
            'financial_institution' => 'Westpac',
            'asset_value' => 5000,
        ]);

        $applications = collect();

        FactoryHelpers::factory('assets')->state('with-application')->createMany([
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
            ->assertOk()
            ->assertFetchedMany($applications);
    }
}
