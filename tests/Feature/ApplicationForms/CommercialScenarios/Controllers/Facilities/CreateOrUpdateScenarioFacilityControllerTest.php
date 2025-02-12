<?php

declare(strict_types=1);

use App\Enums\CommercialLending\FacilityType;
use App\Enums\CommercialLending\Product;
use App\Enums\CommercialLending\RepaymentType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use App\Models\Application\CommercialScenarioSecurity;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

it('creates a proposed facility', function () {
    Passport::actingAs($user = test()->resolveActor('user'));

    $entity = CommercialScenarioEntity::factory()
        ->for(Business::factory())
        ->for(CommercialScenario::factory()
            ->for(Application::factory()->owned($user))
        )
        ->withFacility()
        ->withFacility()
        ->create();

    $security = CommercialScenarioSecurity::factory()
        ->for($entity->commercialScenario)
        ->create();

    postJson(
        uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.facilities.store', [
            'application' => $entity->commercialScenario->application->guid,
            'commercialScenario' => $entity->commercialScenario->id,
            'commercialScenarioEntity' => $entity->id,
        ]),
        data: [
            'type' => FacilityType::New->value,
            'useOfFunds' => 'lorem ipsum',
            'securities' => [
                $security->id,
            ],
            'proposed' => [
                'amountFinanced' => 123.45,
                'product' => Product::AssetFinance->value,
                'lender' => 'Westpac',
                'term' => 48,
                'repaymentType' => RepaymentType::PrincipalAndInterest->value,
                'interestRate' => '12.4',
                'interestRateBuffer' => 2.3,
                'hasManualRepaymentsCalculation' => false,
                'manualMonthlyRepayment' => 100.00,
                'manualAnnualRepayment' => 200.00,
                'manualBufferedMonthlyRepayment' => 400.00,
                'manualBufferedAnnualRepayment' => 500.00,
            ],
            'existing' => [
                'amountFinanced' => 678.90,
                'product' => Product::BillFacility->value,
                'lender' => 'CommBank',
                'term' => 60,
                'repaymentType' => RepaymentType::InterestOnly->value,
                'interestRate' => 6.5,
                'interestRateBuffer' => 1,
                'loanReference' => 'REF1234',
                'hasManualRepaymentsCalculation' => true,
                'manualMonthlyRepayment' => 10.00,
                'manualAnnualRepayment' => 20.00,
                'manualBufferedMonthlyRepayment' => 40.00,
                'manualBufferedAnnualRepayment' => 50.00,
            ],
        ]
    )
        ->assertCreated()
        ->assertJsonStructure([
            'id',
        ])
        ->assertJson([
            'key' => 'F3',
            'type' => FacilityType::New->value,
            'useOfFunds' => 'lorem ipsum',

            'proposedAmountFinanced' => [
                'value' => '123.45',
            ],
            'proposedProduct' => Product::AssetFinance->value,
            'proposedLender' => 'Westpac',
            'proposedTerm' => 48,
            'proposedRepaymentType' => RepaymentType::PrincipalAndInterest->value,
            'proposedInterestRate' => 12.4,
            'proposedInterestRateBuffer' => 2.3,
            'proposedHasManualRepaymentsCalculation' => false,
            'proposedManualMonthlyRepayment' => [
                'value' => '0.00',
            ],
            'proposedManualAnnualRepayment' => [
                'value' => '0.00',
            ],
            'proposedManualBufferedRepayment' => [
                'value' => '0.00',
            ],
            'proposedManualBufferedAnnualRepayment' => [
                'value' => '0.00',
            ],

            'existingAmountFinanced' => [
                'value' => '0.00',
            ],
            'existingProduct' => Product::Other->value,
            'existingLender' => '',
            'existingTerm' => 0,
            'existingRepaymentType' => RepaymentType::InterestOnly->value,
            'existingInterestRate' => 0,
            'existingInterestRateBuffer' => 0,
            'existingLoanReference' => '',
            'existingHasManualRepaymentsCalculation' => false,
            'existingManualMonthlyRepayment' => [
                'value' => '0.00',
            ],
            'existingManualAnnualRepayment' => [
                'value' => '0.00',
            ],
            'existingManualBufferedRepayment' => [
                'value' => '0.00',
            ],
            'existingManualBufferedAnnualRepayment' => [
                'value' => '0.00',
            ],
            'securities' => [
                [
                    'id' => $security->id,
                ],
            ],
        ]);

    expect($entity->refresh()->commercialScenarioFacilities)->toHaveCount(3);
});

it('creates a proposed facility with automated repayment calculations', function () {
    Passport::actingAs($user = test()->resolveActor('user'));

    $entity = CommercialScenarioEntity::factory()
        ->for(Business::factory())
        ->for(CommercialScenario::factory()
            ->for(Application::factory()->owned($user))
        )
        ->withFacility()
        ->withFacility()
        ->create();

    $security = CommercialScenarioSecurity::factory()
        ->for($entity->commercialScenario)
        ->for($entity)
        ->create();

    postJson(
        uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.facilities.store', [
            'application' => $entity->commercialScenario->application->guid,
            'commercialScenario' => $entity->commercialScenario->id,
            'commercialScenarioEntity' => $entity->id,
        ]),
        data: [
            'type' => FacilityType::New->value,
            'useOfFunds' => 'lorem ipsum',
            'securities' => [
                $security->id,
            ],
            'proposed' => [
                'amountFinanced' => 1_000_000,
                'product' => Product::AssetFinance->value,
                'lender' => 'Westpac',
                'term' => 60,
                'repaymentType' => RepaymentType::PrincipalAndInterest->value,
                'interestRate' => 5.0,
                'interestRateBuffer' => 1.5,
                'hasManualRepaymentsCalculation' => false,
            ],
        ]
    )
        ->assertCreated()
        ->assertJsonStructure([
            'id',
        ])
        ->assertJson([
            'key' => 'F3',
            'type' => FacilityType::New->value,
            'useOfFunds' => 'lorem ipsum',

            'proposedAmountFinanced' => [
                'value' => '1000000.00',
            ],
            'proposedProduct' => Product::AssetFinance->value,
            'proposedLender' => 'Westpac',
            'proposedTerm' => 60,
            'proposedRepaymentType' => RepaymentType::PrincipalAndInterest->value,
            'proposedInterestRate' => 5,
            'proposedInterestRateBuffer' => 1.5,
            'proposedHasManualRepaymentsCalculation' => false,
            'proposedManualMonthlyRepayment' => [
                'value' => '0.00',
            ],
            'proposedManualAnnualRepayment' => [
                'value' => '0.00',
            ],
            'proposedManualBufferedRepayment' => [
                'value' => '0.00',
            ],
            'proposedManualBufferedAnnualRepayment' => [
                'value' => '0.00',
            ],
            'proposedMonthlyRepayment' => [
                'value' => '18871.25',
            ],
            'proposedAnnualRepayment' => [
                'value' => '226455.00',
            ],
            'proposedBufferedMonthlyRepayment' => [
                'value' => '19566.17',
            ],
            'proposedBufferedAnnualRepayment' => [
                'value' => '234794.04',
            ],
        ]);

    expect($entity->refresh()->commercialScenarioFacilities)->toHaveCount(3);
});

it('creates an existing facility', function () {
    Passport::actingAs($user = test()->resolveActor('user'));

    $entity = CommercialScenarioEntity::factory()
        ->for(Business::factory())
        ->for(CommercialScenario::factory()
            ->for(Application::factory()->owned($user))
        )
        ->withFacility()
        ->withFacility()
        ->create();

    postJson(
        uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.facilities.store', [
            'application' => $entity->commercialScenario->application->guid,
            'commercialScenario' => $entity->commercialScenario->id,
            'commercialScenarioEntity' => $entity->id,
        ]),
        data: [
            'type' => FacilityType::Existing->value,
            'useOfFunds' => 'lorem ipsum',
            'proposed' => [
                'amountFinanced' => 123.45,
                'product' => Product::AssetFinance->value,
                'lender' => 'Westpac',
                'term' => 48,
                'repaymentType' => RepaymentType::PrincipalAndInterest->value,
                'interestRate' => 12.4,
                'interestRateBuffer' => '2.3',
                'hasManualRepaymentsCalculation' => false,
                'manualMonthlyRepayment' => 100.00,
                'manualAnnualRepayment' => 200.00,
                'manualBufferedMonthlyRepayment' => 400.00,
                'manualBufferedAnnualRepayment' => 500.00,
            ],
            'existing' => [
                'amountFinanced' => 678.90,
                'product' => Product::BillFacility->value,
                'lender' => 'CommBank',
                'term' => 60,
                'repaymentType' => RepaymentType::InterestOnly->value,
                'interestRate' => 6.5,
                'interestRateBuffer' => 1,
                'loanReference' => 'REF1234',
                'hasManualRepaymentsCalculation' => true,
                'manualMonthlyRepayment' => 10.00,
                'manualAnnualRepayment' => 20.00,
                'manualBufferedMonthlyRepayment' => 40.00,
                'manualBufferedAnnualRepayment' => 50.00,
            ],
        ]
    )
        ->assertCreated()
        ->assertJsonStructure([
            'id',
            'key',
        ])
        ->assertJson([
            'type' => FacilityType::Existing->value,
            'useOfFunds' => 'lorem ipsum',

            'existingAmountFinanced' => [
                'value' => '678.90',
            ],
            'existingProduct' => Product::BillFacility->value,
            'existingLender' => 'CommBank',
            'existingTerm' => 60,
            'existingRepaymentType' => RepaymentType::InterestOnly->value,
            'existingInterestRate' => 6.5,
            'existingInterestRateBuffer' => 1,
            'existingLoanReference' => 'REF1234',
            'existingHasManualRepaymentsCalculation' => true,
            'existingManualMonthlyRepayment' => [
                'value' => '10.00',
            ],
            'existingManualAnnualRepayment' => [
                'value' => '20.00',
            ],
            'existingManualBufferedRepayment' => [
                'value' => '40.00',
            ],
            'existingManualBufferedAnnualRepayment' => [
                'value' => '50.00',
            ],

            'proposedAmountFinanced' => [
                'value' => '678.90',
            ],
            'proposedProduct' => Product::BillFacility->value,
            'proposedLender' => 'CommBank',
            'proposedTerm' => 60,
            'proposedRepaymentType' => RepaymentType::InterestOnly->value,
            'proposedInterestRate' => 6.5,
            'proposedInterestRateBuffer' => 1,
            'proposedHasManualRepaymentsCalculation' => true,
            'proposedManualMonthlyRepayment' => [
                'value' => '10.00',
            ],
            'proposedManualAnnualRepayment' => [
                'value' => '20.00',
            ],
            'proposedManualBufferedRepayment' => [
                'value' => '40.00',
            ],
            'proposedManualBufferedAnnualRepayment' => [
                'value' => '50.00',
            ],

            'securities' => [],
        ]);

    expect($entity->refresh()->commercialScenarioFacilities)->toHaveCount(3);
});

it('creates a proposed and existing facility', function () {
    Passport::actingAs($user = test()->resolveActor('user'));

    $entity = CommercialScenarioEntity::factory()
        ->for(Business::factory())
        ->for(CommercialScenario::factory()
            ->for(Application::factory()->owned($user))
        )
        ->withFacility()
        ->withFacility()
        ->create();

    postJson(
        uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.facilities.store', [
            'application' => $entity->commercialScenario->application->guid,
            'commercialScenario' => $entity->commercialScenario->id,
            'commercialScenarioEntity' => $entity->id,
        ]),
        data: [
            'type' => FacilityType::ExistingToBeUpdated->value,
            'useOfFunds' => 'lorem ipsum',
            'proposed' => [
                'amountFinanced' => 123.45,
                'product' => Product::AssetFinance->value,
                'lender' => 'Westpac',
                'term' => 48,
                'repaymentType' => RepaymentType::PrincipalAndInterest->value,
                'interestRate' => 12.4,
                'interestRateBuffer' => 2.3,
                'hasManualRepaymentsCalculation' => true,
                'manualMonthlyRepayment' => 100.00,
                'manualAnnualRepayment' => 200.00,
                'manualBufferedMonthlyRepayment' => 400.00,
                'manualBufferedAnnualRepayment' => 500.00,
            ],
            'existing' => [
                'amountFinanced' => 678.90,
                'product' => Product::BillFacility->value,
                'lender' => 'CommBank',
                'term' => 60,
                'repaymentType' => RepaymentType::InterestOnly->value,
                'interestRate' => 6.5,
                'interestRateBuffer' => 1,
                'loanReference' => 'REF1234',
                'hasManualRepaymentsCalculation' => true,
                'manualMonthlyRepayment' => 10.00,
                'manualAnnualRepayment' => 20.00,
                'manualBufferedMonthlyRepayment' => 40.00,
                'manualBufferedAnnualRepayment' => 50.00,
            ],
        ]
    )
        ->assertCreated()
        ->assertJsonStructure([
            'id',
            'key',
        ])
        ->assertJson([
            'type' => FacilityType::ExistingToBeUpdated->value,
            'useOfFunds' => 'lorem ipsum',

            'existingAmountFinanced' => [
                'value' => '678.90',
            ],
            'existingProduct' => Product::BillFacility->value,
            'existingLender' => 'CommBank',
            'existingTerm' => 60,
            'existingRepaymentType' => RepaymentType::InterestOnly->value,
            'existingInterestRate' => 6.5,
            'existingInterestRateBuffer' => 1,
            'existingLoanReference' => 'REF1234',
            'existingHasManualRepaymentsCalculation' => true,
            'existingManualMonthlyRepayment' => [
                'value' => '10.00',
            ],
            'existingManualAnnualRepayment' => [
                'value' => '20.00',
            ],
            'existingManualBufferedRepayment' => [
                'value' => '40.00',
            ],
            'existingManualBufferedAnnualRepayment' => [
                'value' => '50.00',
            ],

            'proposedAmountFinanced' => [
                'value' => '123.45',
            ],
            'proposedProduct' => Product::AssetFinance->value,
            'proposedLender' => 'Westpac',
            'proposedTerm' => 48,
            'proposedRepaymentType' => RepaymentType::PrincipalAndInterest->value,
            'proposedInterestRate' => 12.4,
            'proposedInterestRateBuffer' => 2.3,
            'proposedHasManualRepaymentsCalculation' => true,
            'proposedManualMonthlyRepayment' => [
                'value' => '100.00',
            ],
            'proposedManualAnnualRepayment' => [
                'value' => '200.00',
            ],
            'proposedManualBufferedRepayment' => [
                'value' => '400.00',
            ],
            'proposedManualBufferedAnnualRepayment' => [
                'value' => '500.00',
            ],

            'securities' => [],
        ]);

    expect($entity->refresh()->commercialScenarioFacilities)->toHaveCount(3);
});

it('updates a facility', function () {
    Passport::actingAs($user = test()->resolveActor('user'));

    $entity = CommercialScenarioEntity::factory()
        ->for(Business::factory())
        ->for(CommercialScenario::factory()
            ->for(Application::factory()->owned($user))
        )
        ->withFacility()
        ->withFacility()
        ->create();

    $security = CommercialScenarioSecurity::factory()
        ->for($entity->commercialScenario)
        ->for($entity)
        ->create();

    patchJson(
        uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.facilities.update', [
            'application' => $entity->commercialScenario->application->guid,
            'commercialScenario' => $entity->commercialScenario->id,
            'commercialScenarioEntity' => $entity->id,
            'commercialScenarioFacility' => $id = $entity->commercialScenarioFacilities->first()->id,
        ]),
        data: [
            'type' => FacilityType::New->value,
            'useOfFunds' => 'lorem ipsum',
            'securities' => [
                $security->id,
            ],
            'proposed' => [
                'amountFinanced' => 123.45,
                'product' => Product::AssetFinance->value,
                'lender' => 'Westpac',
                'term' => 48,
                'repaymentType' => RepaymentType::PrincipalAndInterest->value,
                'interestRate' => 12.4,
                'interestRateBuffer' => 2.3,
                'hasManualRepaymentsCalculation' => false,
                'manualMonthlyRepayment' => 100.00,
                'manualAnnualRepayment' => 200.00,
                'manualBufferedMonthlyRepayment' => 400.00,
                'manualBufferedAnnualRepayment' => 500.00,
            ],
            'existing' => [
                'amountFinanced' => 678.90,
                'product' => Product::BillFacility->value,
                'lender' => 'CommBank',
                'term' => 60,
                'repaymentType' => RepaymentType::InterestOnly->value,
                'interestRate' => 6.5,
                'interestRateBuffer' => 1,
                'loanReference' => 'REF1234',
                'hasManualRepaymentsCalculation' => true,
                'manualMonthlyRepayment' => 10.00,
                'manualAnnualRepayment' => 20.00,
                'manualBufferedMonthlyRepayment' => 40.00,
                'manualBufferedAnnualRepayment' => 50.00,
            ],
        ]
    )
        ->assertOk()
        ->assertJsonStructure([
            'id',
            'key',
        ])
        ->assertJson([
            'id' => $id,
            'type' => FacilityType::New->value,
            'useOfFunds' => 'lorem ipsum',

            'proposedAmountFinanced' => [
                'value' => '123.45',
            ],
            'proposedProduct' => Product::AssetFinance->value,
            'proposedLender' => 'Westpac',
            'proposedTerm' => 48,
            'proposedRepaymentType' => RepaymentType::PrincipalAndInterest->value,
            'proposedInterestRate' => 12.4,
            'proposedInterestRateBuffer' => 2.3,
            'proposedHasManualRepaymentsCalculation' => false,
            'proposedManualMonthlyRepayment' => [
                'value' => '0.00',
            ],
            'proposedManualAnnualRepayment' => [
                'value' => '0.00',
            ],
            'proposedManualBufferedRepayment' => [
                'value' => '0.00',
            ],
            'proposedManualBufferedAnnualRepayment' => [
                'value' => '0.00',
            ],

            'existingAmountFinanced' => [
                'value' => '0.00',
            ],
            'existingProduct' => Product::Other->value,
            'existingLender' => '',
            'existingTerm' => 0,
            'existingRepaymentType' => RepaymentType::InterestOnly->value,
            'existingInterestRate' => 0,
            'existingInterestRateBuffer' => 0,
            'existingLoanReference' => '',
            'existingHasManualRepaymentsCalculation' => false,
            'existingManualMonthlyRepayment' => [
                'value' => '0.00',
            ],
            'existingManualAnnualRepayment' => [
                'value' => '0.00',
            ],
            'existingManualBufferedRepayment' => [
                'value' => '0.00',
            ],
            'existingManualBufferedAnnualRepayment' => [
                'value' => '0.00',
            ],
            'securities' => [
                [
                    'id' => $security->id,
                ],
            ],
        ]);

    expect($entity->refresh()->commercialScenarioFacilities)->toHaveCount(2);
});

it('can save facilities with empty strings', function () {
    Passport::actingAs($user = test()->resolveActor('user'));

    $entity = CommercialScenarioEntity::factory()
        ->for(Business::factory())
        ->for(CommercialScenario::factory()
            ->for(Application::factory()->owned($user))
        )
        ->withFacility()
        ->withFacility()
        ->create();

    postJson(
        uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.facilities.store', [
            'application' => $entity->commercialScenario->application->guid,
            'commercialScenario' => $entity->commercialScenario->id,
            'commercialScenarioEntity' => $entity->id,
        ]),
        data: [
            'type' => FacilityType::ExistingToBeUpdated->value,
            'useOfFunds' => '',
            'proposed' => [
                'amountFinanced' => 123.45,
                'product' => Product::AssetFinance->value,
                'lender' => '',
                'term' => 48,
                'repaymentType' => RepaymentType::PrincipalAndInterest->value,
                'interestRate' => 12.4,
                'interestRateBuffer' => 2.3,
                'hasManualRepaymentsCalculation' => true,
                'manualMonthlyRepayment' => 100.00,
                'manualAnnualRepayment' => 200.00,
                'manualBufferedMonthlyRepayment' => 400.00,
                'manualBufferedAnnualRepayment' => 500.00,
            ],
            'existing' => [
                'amountFinanced' => 678.90,
                'product' => Product::BillFacility->value,
                'lender' => '',
                'term' => 60,
                'repaymentType' => RepaymentType::InterestOnly->value,
                'interestRate' => 6.5,
                'interestRateBuffer' => 1,
                'loanReference' => '',
                'hasManualRepaymentsCalculation' => true,
                'manualMonthlyRepayment' => 10.00,
                'manualAnnualRepayment' => 20.00,
                'manualBufferedMonthlyRepayment' => 40.00,
                'manualBufferedAnnualRepayment' => 50.00,
            ],
        ]
    )
        ->assertCreated()
        ->assertJson([
            'useOfFunds' => '',
            'existingLender' => '',
            'existingLoanReference' => '',
            'proposedLender' => '',
        ]);
});
