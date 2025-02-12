<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommercialScenarios\Controllers\Facilities;

use App\ApplicationForms\CommercialScenarios\Controllers\Facilities\CalculateScenarioFacilityRepaymentsController;
use App\Enums\CommercialLending\FacilityType;
use App\Enums\CommercialLending\RepaymentType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

const DEFAULT_LOAN_INPUTS = [
    'amountFinanced' => 1_000_000,
    'term' => 60,
    'repaymentType' => RepaymentType::PrincipalAndInterest->value,
    'interestRate' => 5,
    'interestRateBuffer' => 1.5,
];

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->entity = CommercialScenarioEntity::factory()
        ->for(Business::factory())
        ->for(CommercialScenario::factory()
            ->for(Application::factory()->owned($this->actor))
        )->create();
});

describe(CalculateScenarioFacilityRepaymentsController::class, function () {
    it('authorizes the create endpoint', function () {
        $this->entity->commercialScenario->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.facilities.calculate-repayments', [
                'application' => $this->entity->commercialScenario->application->guid,
                'commercialScenario' => $this->entity->commercialScenario->id,
                'commercialScenarioEntity' => $this->entity->id,
            ]),
            headers: $this->authenticateAsActor(),
        )->assertForbidden();
    });

    it('can calculate repayments for singular facilities', function (FacilityType $facilityType, string $facilityTypeKey) {
        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.facilities.calculate-repayments', [
                'application' => $this->entity->commercialScenario->application->guid,
                'commercialScenario' => $this->entity->commercialScenario->id,
                'commercialScenarioEntity' => $this->entity->id,
            ]),
            data: [
                'type' => $facilityType->value,
                $facilityTypeKey => DEFAULT_LOAN_INPUTS,
            ],
            headers: $this->authenticateAsActor()
        )->assertOk()->tap(fn (TestResponse $response) => assertRepaymentValid($response, $facilityTypeKey));
    })->with([
        [FacilityType::Existing, 'existing'],
        [FacilityType::ExistingToBePaidOut, 'existing'],
        [FacilityType::New, 'proposed'],
    ]);

    it('can calculate repayments for replacement facilities', function () {
        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.facilities.calculate-repayments', [
                'application' => $this->entity->commercialScenario->application->guid,
                'commercialScenario' => $this->entity->commercialScenario->id,
                'commercialScenarioEntity' => $this->entity->id,
            ]),
            data: [
                'type' => FacilityType::ExistingToBeUpdated,
                'existing' => DEFAULT_LOAN_INPUTS,
                'proposed' => DEFAULT_LOAN_INPUTS,
            ],
            headers: $this->authenticateAsActor()
        )->assertOk()->tap(function (TestResponse $response) {
            assertRepaymentValid($response, 'existing');
            assertRepaymentValid($response, 'proposed');
        });
    });

    it('calculates the additional funds', function (FacilityType $type, string $expectedAdditionalFunds) {
        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.facilities.calculate-repayments', [
                'application' => $this->entity->commercialScenario->application->guid,
                'commercialScenario' => $this->entity->commercialScenario->id,
                'commercialScenarioEntity' => $this->entity->id,
            ]),
            data: [
                'type' => $type->value,
                'existing' => [
                    'amountFinanced' => 1_000_000,
                    'term' => 60,
                    'repaymentType' => RepaymentType::PrincipalAndInterest->value,
                    'interestRate' => 5,
                    'interestRateBuffer' => 1.5,
                ],
                'proposed' => [
                    'amountFinanced' => 3_000_000,
                    'term' => 60,
                    'repaymentType' => RepaymentType::PrincipalAndInterest->value,
                    'interestRate' => 5,
                    'interestRateBuffer' => 1.5,
                ],
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertOk()
            ->assertJson([
                'additionalFunds' => ['value' => $expectedAdditionalFunds],
            ]);
    })->with([
        'New' => [
            FacilityType::New,
            '3000000.00',
        ],
        'Existing' => [
            FacilityType::Existing,
            '0.00',
        ],
        'Existing to be Paid Out' => [
            FacilityType::ExistingToBePaidOut,
            '0.00',
        ],
        'Existing to be Updated' => [
            FacilityType::ExistingToBeUpdated,
            '2000000.00',
        ],
    ]);

    function assertRepaymentValid(TestResponse $response, string $facilityTypeKey): void
    {
        expect($response->json($facilityTypeKey))
            ->actualMonthlyRepayment->value->toBe('18871.25')
            ->actualAnnualRepayment->value->toBe('226455.00')
            ->bufferMonthlyRepayment->value->toBe('19566.17')
            ->bufferAnnualRepayment->value->toBe('234794.04');
    }
});
