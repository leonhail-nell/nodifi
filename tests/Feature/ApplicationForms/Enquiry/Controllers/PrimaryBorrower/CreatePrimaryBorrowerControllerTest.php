<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\People\Controllers;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\ApplicationForms\RoleTree\Events\BusinessAddedToRoleTree;
use App\Enums\CommercialLending\AnzsicDescription;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds\Business as BusinessKind;
use App\Nodifi\Enum\Values\State;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Event;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    Date::setTestNow('2020-06-25');

    $this->actor = $this->resolveActor('admin');

    $this->application = Application::factory()->withLoan()->create([
        'guid' => 'my-cool-application',
        'owner_user_id' => $this->actor->id,
    ]);
});

describe('the update primary borrower controller endpoint', function () {
    it('authenticates the endpoint', function () {
        postJson(
            route('api.v2.applications.forms.enquiry.business.store', [
                'application' => $this->application->guid,
            ])
        )
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        postJson(
            uri: route('api.v2.applications.forms.enquiry.business.store', [
                'application' => $this->application->guid,
            ]),
            headers: $this->authenticateAs($this->resolveActor('user'))
        )
            ->assertForbidden();
    });

    it('fails when the entity type is null', function () {
        postJson(
            route('api.v2.applications.forms.enquiry.business.store', [
                'application' => $this->application->guid,
            ]),
            [
                'entityType' => null,
            ],
            $this->authenticateAsActor()
        )
            ->assertUnprocessable();
    });

    it('creates a primary business record with only some fields provided', function () {
        Event::fake();

        postJson(
            route('api.v2.applications.forms.enquiry.business.store', [
                'application' => $this->application->guid,
            ]),
            [
                'selectExisting' => false,
                'entityType' => BusinessKind::company(),
                'legalEntityName' => 'Gilly Industries',
            ],
            $this->authenticateAsActor()
        )
            ->assertCreated()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(BusinessData::class)
                    ->and($response->json())
                    ->legalEntityName->toBe('Gilly Industries')
                    ->and(Business::latest()->first())
                    ->business_legal_name->toBe('Gilly Industries');
            });

        Event::assertDispatched(BusinessAddedToRoleTree::class);
    });

    it('creates a primary business record with all fields on the request', function () {
        postJson(
            route('api.v2.applications.forms.enquiry.business.store', [
                'application' => $this->application->guid,
            ]),
            [
                'selectExisting' => false,
                'entityType' => BusinessKind::company(),
                'industry' => AnzsicDescription::AdultCommunityAndOtherEducationNec->value,
                'abn' => '49109875756',
                'acn' => '000250000',
                'legalEntityName' => 'Gilly Industries',
                'businessName' => 'Ruben Incorporated',
                'website' => 'https://www.google.com',
                'abnRegistrationDate' => '2019-06-25',
                'gstRegistrationDate' => '2019-06-25',
                'businessNotes' => 'Best Company in the world/universe',
                'address' => [
                    'streetNumber' => '262',
                    'streetName' => 'Marion',
                    'streetType' => 'Road',
                    'suburb' => 'Netley',
                    'postcode' => '5037',
                    'state' => State::southAustralia(),
                ],
            ],
            $this->authenticateAsActor()
        )
            ->assertCreated()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(BusinessData::class)
                    ->and(Business::latest()->first())
                    ->kind_id->toBe(BusinessKind::company()->value)
                    ->abn_number->toBe('49109875756')
                    ->acn_number->toBe('000250000')
                    ->current_address->fullAddress()->toBe('262 Marion Road, Netley, South Australia, 5037');
            });

        expect(Business::latest()
            ->first()
            ->calculators()
            ->financialScorecards()
            ->first()->input
        )->not->toBeNull();
    });

    it('returns validation error when kind is trust and no trust type specified', function () {
        postJson(
            route('api.v2.applications.forms.enquiry.business.store', [
                'application' => $this->application->guid,
            ]),
            [
                'selectExisting' => false,
                'entityType' => BusinessKind::trust(),
                'kindId' => BusinessKind::trust(),
                'industry' => AnzsicDescription::AdultCommunityAndOtherEducationNec->value,
                'abn' => '49109875756',
                'acn' => '000250000',
                'legalEntityName' => 'Gilly Industries',
                'businessName' => 'Ruben Incorporated',
                'website' => 'https://www.google.com',
                'abnRegistrationDate' => '2019-06-25',
                'gstRegistrationDate' => '2019-06-25',
                'businessNotes' => 'Best Company in the world/universe',
                'address' => [
                    'streetNumber' => '262',
                    'streetName' => 'Marion',
                    'streetType' => 'Road',
                    'suburb' => 'Netley',
                    'postcode' => '5037',
                    'state' => State::southAustralia(),
                ],
            ],
            $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertValidationFields('trustType');

        assertDatabaseCount('businesses', 0);
    });
});
