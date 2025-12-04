<?php

declare(strict_types=1);

use App\ApplicationForms\Enquiry\Controllers\PrimaryBorrower\CreatePrimaryIndividualController;
use App\ApplicationForms\Enquiry\Data\Responses\PersonalDetailsData;
use App\Calculators\Enums\CalculatorType;
use App\Features\CommercialSoleTrader;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\State;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    Feature::define(CommercialSoleTrader::class, true);

    Date::setTestNow('2020-06-25');

    $this->actor = $this->resolveActor('user_manager');

    $this->application = Application::factory()->withLoan()->create([
        'guid' => 'my-cool-application',
        'owner_user_id' => $this->actor->id,
    ]);
});

describe(CreatePrimaryIndividualController::class, function () {
    it('authenticates the endpoint', function () {
        postJson(
            route('api.v2.applications.forms.enquiry.individual.store', [
                'application' => $this->application->guid,
            ])
        )
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        actingAs($this->resolveActor('user'));

        postJson(
            uri: route('api.v2.applications.forms.enquiry.individual.store', [
                'application' => $this->application->guid,
            ]),
        )
            ->assertForbidden();
    });

    it('prevents access if requesting user does not have feature enabled', function () {
        Feature::define(CommercialSoleTrader::class, false);
        actingAs($this->actor);

        postJson(
            uri: route('api.v2.applications.forms.enquiry.individual.store', [
                'application' => $this->application->guid,
            ]),
        )
            ->assertForbidden();
    });

    it('creates a primary individual record with only some fields provided', function () {
        actingAs($this->actor);

        postJson(
            route('api.v2.applications.forms.enquiry.individual.store', [
                'application' => $this->application->guid,
            ]),
            [
                'personalDetails' => [
                    'firstName' => 'John',
                    'middleName' => null,
                    'lastName' => 'Doe',
                ],
            ],
        )
            ->assertCreated()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(PersonalDetailsData::class)
                    ->and($response->json())
                    ->firstName->toBe('John')
                    ->lastName->toBe('Doe')
                    ->phone->toBe('')
                    ->email->toBe('');
            });
    });

    it('creates a primary individual record with all fields on the request', function () {
        actingAs($this->actor);

        postJson(
            route('api.v2.applications.forms.enquiry.individual.store', [
                'application' => $this->application->guid,
            ]),
            [
                'personalDetails' => [
                    'firstName' => 'John',
                    'middleName' => 'Middle',
                    'lastName' => 'Doe',
                    'phone' => '0412345678',
                    'email' => 'john@example.com',
                    'isSoleTrader' => true,
                    'address' => [
                        'streetNumber' => '123',
                        'streetName' => 'Test',
                        'streetType' => 'Street',
                        'suburb' => 'Testville',
                        'postcode' => '5000',
                        'state' => State::southAustralia(),
                    ],
                ],
            ],
        )
            ->assertCreated()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(PersonalDetailsData::class);

                expect(Person::latest()->first())
                    ->first_name->toBe('John')
                    ->middle_name->toBe('Middle')
                    ->last_name->toBe('Doe')
                    ->mobile_phone->toBe('0412345678')
                    ->email->toBe('john@example.com')
                    ->is_sole_trader->toBeTrue()
                    ->currentOccupancy->address->fullAddress()->toBe('123 Test Street, Testville, South Australia, 5000');
            });
    });

    it('creates a financial scorecard for the primary if for a commercial application', function () {
        actingAs($this->actor);

        $application = Application::factory()->withLoan()->commercialLending()->create([
            'guid' => 'my-commercial-application',
            'owner_user_id' => $this->actor->id,
        ]);

        postJson(
            route('api.v2.applications.forms.enquiry.individual.store', [
                'application' => $application->guid,
            ]),
            [
                'personalDetails' => [
                    'firstName' => 'John',
                    'middleName' => 'Middle',
                    'lastName' => 'Doe',
                    'phone' => '0412345678',
                    'email' => 'john@example.com',
                    'address' => [
                        'streetNumber' => '123',
                        'streetName' => 'Test',
                        'streetType' => 'Street',
                        'suburb' => 'Testville',
                        'postcode' => '5000',
                        'state' => State::southAustralia(),
                    ],
                ],
            ],
        )
            ->assertCreated();

        // Assert person has a financial scorecard
        expect(($person = $application->refresh()->people->first())->calculators)
            ->toHaveCount(1)
            ->and($person->calculators->first())
            ->type->toBe(CalculatorType::FinancialScorecard)
            ->analysis()->exists()->toBeTrue();

        expect($consolidatedScorecard = $application->calculators()
            ->financialScorecards()
            ->whereJsonContains('aggregate_children', $person->calculators->first()->id)
            ->first()
        )
            ->not->toBeNull()
            ->type->toBe(CalculatorType::FinancialScorecard);

        expect($consolidatedScorecard->aggregate_children)
            ->toHaveCount(1)
            ->toContain($person->calculators->first()->id);
    });
});
