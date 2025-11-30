<?php

declare(strict_types=1);

use App\ApplicationForms\Enquiry\Controllers\PrimaryBorrower\CreatePrimaryIndividualController;
use App\ApplicationForms\Enquiry\Data\Responses\PersonalDetailsData;
use App\ApplicationForms\RoleTree\Events\RootIndividualAddedToRoleTree;
use App\Features\CommercialSoleTrader;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\State;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Event;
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
        Event::fake();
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

        Event::assertDispatched(RootIndividualAddedToRoleTree::class);
    });

    it('creates a primary individual record with all fields on the request', function () {
        Event::fake();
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

        Event::assertDispatched(RootIndividualAddedToRoleTree::class);
    });
});
