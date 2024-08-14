<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommericalScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Controllers\CalculateDebtServicingRatiosController;
use App\ApplicationForms\CommercialScenarios\Data\Responses\DebtServicingRatios\DebtServicingRatioOutput;
use App\ApplicationForms\RoleTree\Events\BusinessAddedToRoleTree;
use App\Calculators\FinancialScorecards\Data\Period;
use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Calculators\FinancialScorecards\Enums\PeriodType;
use App\Data\CommercialScenarios\FacilityData;
use App\Enums\CommercialLending\DebtServicingMethod;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\CommercialScenario;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Database\Seeders\Tests\Applications\CommercialLendingSeeder;
use Illuminate\Support\Facades\Date;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    Passport::actingAs($this->actor = $this->resolveActor('user'));

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor,
    ]);

    $this->scenario = CommercialScenario::factory()
        ->for($this->application)
        ->withEntity()
        ->withEntity()
        ->create();

    $this->businesses = $this->scenario->commercialScenarioEntities->pluck('business');

    // Generate the financial scorecards for the each Business in the scenario
    $this->businesses->each(
        fn ($business) => Calculator::factory()
            ->financialScorecard()
            ->for($this->application)
            ->hasAttached($business)
            ->create()
    );
});

describe(CalculateDebtServicingRatiosController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.calculate-debt-servicing', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [],
        )->assertForbidden();
    });

    it('handles the debt servicing inputs being null', function () {
        postJson(
            route('api.v2.applications.forms.commercial-scenarios.calculate-debt-servicing', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            [
                'debtServicingMethod' => null,
                'debtServicingBusinesses' => null,
            ],
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(
                fn ($response) => expect($response)
                    ->toHaveDataStructure(DebtServicingRatioOutput::class)
                    ->and($response->json())
                    ->existingServicingRatios
                    ->years->toHaveLength(0)
                    ->proposedServicingRatios
                    ->years->toHaveLength(0)
            );
    });

    it('handles the calculation of multiple business scorecards of matching financial periods', function () {
        postJson(
            route(
                'api.v2.applications.forms.commercial-scenarios.calculate-debt-servicing', [
                    'application' => $this->application->guid,
                    'commercialScenario' => $this->scenario->id,
                ]
            ),
            [
                'debtServicingMethod' => DebtServicingMethod::SelectBusinesses,
                'debtServicingBusinesses' => $this->businesses->pluck('id')->all(),
            ],
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(
                fn ($response) => expect($response)
                    ->toHaveDataStructure(DebtServicingRatioOutput::class)
                    ->and($response->json())
                    ->existingServicingRatios
                    ->years->toHaveLength(4)
                    ->availableServicing->{0}
                    ->years->toHaveLength(4)
                    ->proposedServicingRatios
                    ->years->toHaveLength(4)
            );
    });

    it('defaults the calculation of debt servicing to all scorecards on the application part tree if specific range not selected', function () {
        $this->businesses->each(
            fn ($business) => AddApplicationPart::make($this->application)
                ->add($business)
                ->toLoan()
                ->asPrimaryApplicant()
                ->save()
        );

        postJson(
            route(
                'api.v2.applications.forms.commercial-scenarios.calculate-debt-servicing', [
                    'application' => $this->application->guid,
                    'commercialScenario' => $this->scenario->id,
                ]
            ),
            [
                'debtServicingMethod' => DebtServicingMethod::SelectBusinesses,
                'debtServicingBusinesses' => [],
            ],
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(
                fn ($response) => expect($response)
                    ->toHaveDataStructure(DebtServicingRatioOutput::class)
                    ->and($response->json())
                    ->existingServicingRatios
                    ->years->toHaveLength(4)
                    ->availableServicing->{0}
                    ->years->toHaveLength(4)
                    ->proposedServicingRatios
                    ->years->toHaveLength(4)
            );
    });

    it('handles the calculation of multiple business scorecards with a mismatch of financial periods', function () {
        $firstScorecard = Calculator::financialScorecards()
            ->forApplication($this->application)
            ->forBusinesses(...$this->businesses->pluck('id'))
            ->first();
        $initialLength = $firstScorecard->input->periods->count();

        // Remove one period from the first scorecard
        $firstScorecard->input->periods->toCollection()->pop();
        $firstScorecard->save();

        postJson(
            route(
                'api.v2.applications.forms.commercial-scenarios.calculate-debt-servicing', [
                    'application' => $this->application->guid,
                    'commercialScenario' => $this->scenario->id,
                ]
            ),
            [
                'debtServicingMethod' => DebtServicingMethod::SelectBusinesses,
                'debtServicingBusinesses' => $this->businesses->pluck('id')->all(),
            ],
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(
                fn ($response) => expect($response)
                    ->toHaveDataStructure(DebtServicingRatioOutput::class)
                    ->and($response->json())
                    ->existingServicingRatios
                    ->years->toHaveLength($initialLength - 1)
                    ->availableServicing->{0}
                    ->years->toHaveLength($initialLength - 1)
                    ->proposedServicingRatios
                    ->years->toHaveLength($initialLength - 1)
            );
    });

    it('handles the calculation of the consolidated group scorecard', function () {
        $this->application->loan->consolidated_group_name = 'My Consolidated Group';

        postJson(
            route(
                'api.v2.applications.forms.commercial-scenarios.calculate-debt-servicing', [
                    'application' => $this->application->guid,
                    'commercialScenario' => $this->scenario->id,
                ]
            ),
            [
                'debtServicingMethod' => DebtServicingMethod::ConsolidatedGroup,
                'debtServicingBusinesses' => null,
            ],
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(
                fn ($response) => expect($response)
                    ->toHaveDataStructure(DebtServicingRatioOutput::class)
            );
    });

    it('handles null input on scorecard', function () {
        $firstScorecard = Calculator::financialScorecards()
            ->forApplication($this->application)
            ->forBusinesses(...$this->businesses->pluck('id'))
            ->first();

        $firstScorecard->update([
            'input' => null,
        ]);

        postJson(
            route(
                'api.v2.applications.forms.commercial-scenarios.calculate-debt-servicing', [
                    'application' => $this->application->guid,
                    'commercialScenario' => $this->scenario->id,
                ]
            ),
            [
                'debtServicingMethod' => DebtServicingMethod::SelectBusinesses,
                'debtServicingBusinesses' => $this->businesses->pluck('id')->all(),
            ],
            $this->authenticateAsActor()
        )
            ->assertOk();
    });

    it('calculates when empty facilities are present', function () {
        $this->scenario->commercialScenarioEntities->first()->update([
            'facilities' => [
                new FacilityData(
                    key: 'F1',
                    product: null,
                    lender: '',
                    existingLoan: null,
                    existingRepayment: null,
                    proposedLoan: null,
                    proposedRepayment: null,
                    securedBy: [],
                ),
            ],
        ]);

        postJson(
            route(
                'api.v2.applications.forms.commercial-scenarios.calculate-debt-servicing', [
                    'application' => $this->application->guid,
                    'commercialScenario' => $this->scenario->id,
                ]
            ),
            [
                'debtServicingMethod' => DebtServicingMethod::SelectBusinesses,
                'debtServicingBusinesses' => $this->businesses->pluck('id')->all(),
            ],
            $this->authenticateAsActor()
        )
            ->assertOk();
    });

    it('selects the recent consolidated group scorecard when there are many', function () {
        $this->seed(CommercialLendingSeeder::class);

        $application = Application::all()->last();
        $application->forceFill([
            'owner_user_id' => $this->actor->id,
        ]);
        $application->save();

        $scorecard = Calculator::forApplication($application)
            ->forConsolidatedGroup()
            ->first();

        $anotherScorecard = $scorecard->replicate(['id', 'created_at', 'updated_at']);
        $anotherScorecard->forceFill([
            'input' => new Scorecard(
                businessName: '',
                description: '',
                businessId: '',
                numberOfPeriods: '1',
                periodType: PeriodType::Financial,
                periods: Period::collection([$scorecard->input->periods->first()]),
                toYear: '2024',
            ),
            'created_at' => Date::now()->addDay(),
        ]);
        $anotherScorecard->save();

        postJson(
            route(
                'api.v2.applications.forms.commercial-scenarios.calculate-debt-servicing', [
                    'application' => $application->guid,
                    'commercialScenario' => $application->commercialScenarios->first()->id,
                ]
            ),
            [
                'debtServicingMethod' => DebtServicingMethod::ConsolidatedGroup,
            ],
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response->json('existingServicingRatios.years'))->toHaveCount(1);
            });
    });

    it('can calculate debt servicing ratios with multiple empty financial scorecards', function () {
        $part1 = AddApplicationPart::make($this->application)
            ->add(Business::factory()->create())
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        $part2 = AddApplicationPart::make($this->application)
            ->add(Business::factory()->create())
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        BusinessAddedToRoleTree::dispatch($this->application, $part1);
        BusinessAddedToRoleTree::dispatch($this->application, $part2);

        postJson(
            route(
                'api.v2.applications.forms.commercial-scenarios.calculate-debt-servicing', [
                    'application' => $this->application->guid,
                    'commercialScenario' => $this->scenario->id,
                ]
            ),
            [
                'debtServicingMethod' => DebtServicingMethod::SelectBusinesses,
                'debtServicingBusinesses' => [],
            ],
            $this->authenticateAsActor()
        )
            ->assertOk();
    });
});
