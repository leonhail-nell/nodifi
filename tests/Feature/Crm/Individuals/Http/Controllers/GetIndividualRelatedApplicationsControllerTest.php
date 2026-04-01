<?php

declare(strict_types=1);

namespace Tests\Feature\Crm\Individuals\Http\Controllers;

use App\Crm\Deals\Enum\DealRole;
use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lender;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Models\Crm\RelatedContact;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('user');

    $this->broker->groups()->attach($this->brokerGroup);
    $this->broker->defaultGroup()->associate($this->brokerGroup);
    $this->broker->save();

    actingAs($this->broker);

    $this->individual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    // Clear existing applications to prevent leakage
    Application::query()->delete();

    Date::setTestNow('2025-01-01');

    // Application 1: Solicitor
    $this->app1 = tap(Application::factory()
        ->owned($this->broker)
        ->withCompanyApplicant(['business_legal_name' => 'Amoeba Business'])
        ->withPurchases([
            'year_of_manufacture' => 2024,
            'make' => 'Test',
            'model' => 'Loan',
            'variant' => 'X',
            'purchase_price' => 10000,
            'cash_deposit' => 0,
            'trade_in_amount' => 0,
            'payout_amount' => 0,
        ])
        ->create(['group_id' => $this->brokerGroup->id]),
        function (Application $app) {
            $app->loan->update([
                'actual_lender_id' => Lender::where('slug', LenderSlug::Pepper->value)->value('id'),
            ]);

            $app->update([
                'status' => ApplicationStatus::submitted(),
                'enquiry_reference' => 'ENQ-12345',
            ]);

            RelatedContact::create([
                'application_id' => $app->id,
                'individual_id' => $this->individual->id,
                'roles' => [DealRole::Solicitor],
            ]);
        });

    // Application 2: Director
    Date::setTestNow('2025-02-01');

    $this->app2 = tap(Application::factory()
        ->owned($this->broker)
        ->withCompanyApplicant(['business_legal_name' => 'Carbonara Business'])
        ->withPurchases([
            'year_of_manufacture' => 2024,
            'make' => 'Tesla',
            'model' => 'Model 3',
            'variant' => 'X',
            'purchase_price' => 561_123.36,
            'cash_deposit' => 150_000,
            'trade_in_amount' => 0,
            'payout_amount' => 37_854.12,
        ])
        ->create(['group_id' => $this->brokerGroup->id]),
        function (Application $app) {
            $app->loan->update([
                'actual_lender_id' => Lender::where('slug', LenderSlug::Capital->value)->value('id'),
                'actual_ppsr_fee' => 6,
                'ppsr_fee_financed' => false,
                'actual_broker_fee' => 2222.22,
                'actual_bank_fees' => 990,
                'actual_risk_fee' => 0,
            ]);

            $app->update([
                'status' => ApplicationStatus::closedWon(),
                'description' => 'Director related app',
                'enquiry_reference' => 'ENL-67890',
            ]);

            $director = Person::factory()
                ->fromIndividual($this->individual)
                ->create();

            $app->people()->save($director);

            AddApplicationPart::make($app)
                ->add($director)
                ->to($app->primaryBusiness())
                ->as(Kinds\Part::director())
                ->save();
        });

    Date::setTestNow('2025-03-01');

    // Application 3: Accountant
    $this->app3 = tap(Application::factory()
        ->owned($this->broker)
        ->withCompanyApplicant(['business_legal_name' => 'Bolognese Business'])
        ->withPurchases([
            'year_of_manufacture' => 2024,
            'make' => 'Test',
            'model' => 'Loan',
            'variant' => 'X',
            'purchase_price' => 10000,
            'cash_deposit' => 0,
            'trade_in_amount' => 0,
            'payout_amount' => 0,
        ])
        ->create(['group_id' => $this->brokerGroup->id]),
        function (Application $app) {
            $app->loan->update([
                'actual_lender_id' => Lender::where('slug', LenderSlug::Azora->value)->value('id'),
                'description' => 'Test Loan',
            ]);

            $app->update([
                'status' => ApplicationStatus::submitted(),
                'description' => 'Accountant related app',
                'enquiry_reference' => 'ENT-55667',
            ]);

            RelatedContact::create([
                'application_id' => $app->id,
                'individual_id' => $this->individual->id,
                'roles' => [DealRole::Accountant],
            ]);
        });
});

it('returns paginated related applications for the individual', function () {
    getJson(route('api.v2.individuals.related-applications', ['individual' => $this->individual->id]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 3) // App 1, 2, 3 should all be there, sorted by ID/updatedAt by default
            ->where('data.0.id', $this->app3->id)
            ->has('data.0', fn (AssertableJson $json) => $json
                ->has('id')
                ->has('applicationGuid')
                ->where('enquiryReference', 'ENT-55667')
                ->where('description', 'Accountant related app')
                ->has('roles')
                ->etc()
            )
            ->where('data.1.id', $this->app2->id)
            ->has('data.1', fn (AssertableJson $json) => $json
                ->has('id')
                ->has('applicationGuid')
                ->where('enquiryReference', 'ENL-67890')
                ->where('description', 'Director related app')
                ->has('roles')
                ->etc()
            )
            ->where('data.2.id', $this->app1->id)
            ->has('data.2', fn (AssertableJson $json) => $json
                ->has('id')
                ->has('applicationGuid')
                ->where('enquiryReference', 'ENQ-12345')
                ->where('description', '$10,000 2024 Test Loan X') // default description from purchase
                ->has('roles')
                ->etc()
            )
            ->etc()
        );
});

it('handles pagination', function () {
    getJson(route('api.v2.individuals.related-applications', [
        'individual' => $this->individual->id,
        'per_page' => 2,
        'page' => 1,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 2)
            ->where('meta.current_page', 1)
            ->where('meta.per_page', 2)
            ->etc()
        );
});

it('can filter applications by description, enquiry reference, applicant or roles', function () {
    // Description part
    getJson(route('api.v2.individuals.related-applications', [
        'individual' => $this->individual->id,
        'filter' => 'loan x',
    ]))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $this->app1->id);

    // Role
    getJson(route('api.v2.individuals.related-applications', [
        'individual' => $this->individual->id,
        'filter' => 'Direc',
    ]))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $this->app2->id);

    // Enquiry reference
    getJson(route('api.v2.individuals.related-applications', [
        'individual' => $this->individual->id,
        'filter' => 'ENQ-12345',
    ]))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $this->app1->id);

    // Applicant
    getJson(route('api.v2.individuals.related-applications', [
        'individual' => $this->individual->id,
        'filter' => 'Amoeba',
    ]))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $this->app1->id);

    getJson(route('api.v2.individuals.related-applications', [
        'individual' => $this->individual->id,
        'filter' => 'Carbonara',
    ]))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $this->app2->id);

    getJson(route('api.v2.individuals.related-applications', [
        'individual' => $this->individual->id,
        'filter' => 'Bolognese',
    ]))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $this->app3->id);
});

it('can sort applications', function () {
    // Sort by description ASC
    getJson(route('api.v2.individuals.related-applications', [
        'individual' => $this->individual->id,
        'sort' => 'description',
        'order' => 1,
    ]))
        ->assertOk()
        ->assertJsonPath('data.0.id', $this->app1->id)
        ->assertJsonPath('data.1.id', $this->app3->id)
        ->assertJsonPath('data.2.id', $this->app2->id);

    // Sort by description DESC
    getJson(route('api.v2.individuals.related-applications', [
        'individual' => $this->individual->id,
        'sort' => 'description',
        'order' => 0,
    ]))
        ->assertOk()
        ->assertJsonPath('data.0.id', $this->app2->id)
        ->assertJsonPath('data.1.id', $this->app3->id)
        ->assertJsonPath('data.2.id', $this->app1->id);

    // Sort by updated_at ASC
    getJson(route('api.v2.individuals.related-applications', [
        'individual' => $this->individual->id,
        'sort' => 'updated_at',
        'order' => 1,
    ]))
        ->assertOk()
        ->assertJsonPath('data.0.id', $this->app1->id)
        ->assertJsonPath('data.1.id', $this->app2->id)
        ->assertJsonPath('data.2.id', $this->app3->id);

    // Sort by updated_at DESC
    getJson(route('api.v2.individuals.related-applications', [
        'individual' => $this->individual->id,
        'sort' => 'updated_at',
        'order' => 0,
    ]))
        ->assertOk()
        ->assertJsonPath('data.0.id', $this->app3->id)
        ->assertJsonPath('data.1.id', $this->app2->id)
        ->assertJsonPath('data.2.id', $this->app1->id);

    // Sort by lender ASC
    getJson(route('api.v2.individuals.related-applications', [
        'individual' => $this->individual->id,
        'sort' => 'lender',
        'order' => 1,
    ]))
        ->assertOk()
        ->assertJsonPath('data.0.id', $this->app3->id)
        ->assertJsonPath('data.1.id', $this->app2->id)
        ->assertJsonPath('data.2.id', $this->app1->id);

    // Sort by lender DESC
    getJson(route('api.v2.individuals.related-applications', [
        'individual' => $this->individual->id,
        'sort' => 'lender',
        'order' => 0,
    ]))
        ->assertOk()
        ->assertJsonPath('data.0.id', $this->app1->id)
        ->assertJsonPath('data.1.id', $this->app2->id)
        ->assertJsonPath('data.2.id', $this->app3->id);
});
