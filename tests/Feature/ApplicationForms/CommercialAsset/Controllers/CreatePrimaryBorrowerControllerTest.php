<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommercialAsset\Controllers;

use App\ApplicationForms\CommercialAsset\PrimaryBorrower\Http\Controllers\CreatePrimaryBorrowerController;
use App\ApplicationForms\Data\Responses\BusinessData;
use App\ApplicationForms\RoleTree\Events\BusinessAddedToRoleTree;
use App\Enums\CommercialLending\AnzsicDescription;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\State;
use Illuminate\Support\Facades\Event;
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
});

describe(CreatePrimaryBorrowerController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        postJson(
            route('api.v2.applications.forms.commercial-asset.primary-borrower.store', [
                'application' => $this->application->guid,
            ])
        )
            ->assertForbidden();
    });

    it('creates primary borrower', function () {
        Event::fake();

        postJson(
            route('api.v2.applications.forms.commercial-asset.primary-borrower.store', [
                'application' => $this->application->guid,
            ]),
            [
                'selectExisting' => false,
                'entityType' => Kinds\Business::company(),
                'industry' => AnzsicDescription::KiwifruitGrowing->value,
                'abn' => '49109875756',
                'acn' => '000250000',
                'legalEntityName' => 'Kiwi Fruit Inc',
                'businessName' => 'Mr Kiwi Fruit man',
                'website' => 'https://www.kiwifruitman.com',
                'abnRegistrationDate' => '2019-06-25',
                'gstRegistrationDate' => '2019-06-25',
                'businessNotes' => 'I grow kiwis',
                'address' => [
                    'streetNumber' => '262',
                    'streetName' => 'Marion',
                    'streetType' => 'Road',
                    'suburb' => 'Netley',
                    'postcode' => '5037',
                    'state' => State::southAustralia(),
                    'country' => Country::australia(),
                ],
            ]
        )
            ->assertCreated()
            ->assertJsonStructure(BusinessData::structure());

        Event::assertDispatched(BusinessAddedToRoleTree::class);
    });

    it('creates primary borrower #2', function () {
        Event::fake();

        $this->application->businesses()->save(
            Business::factory()->primaryCompanyBusiness()->withAddress()->create(),
        );

        postJson(
            route('api.v2.applications.forms.commercial-asset.primary-borrower.store', [
                'application' => $this->application->guid,
            ]),
            [
                'entityType' => Kinds\Business::company(),
            ]
        )
            ->assertUnprocessable();

        Event::assertNotDispatched(BusinessAddedToRoleTree::class);
    });

    it('creates primary borrower using existing business', function () {
        Event::fake();

        $this->application->businesses()->save(
            $business = Business::factory()->create(),
        );

        postJson(
            route('api.v2.applications.forms.commercial-asset.primary-borrower.store', [
                'application' => $this->application->guid,
            ]),
            [
                'selectExisting' => true,
                'businessId' => $business->id,
                'partKindId' => Kinds\Part::applicant(),
                'kindId' => Kinds\Business::company(),
            ]
        )
            ->assertCreated()
            ->assertJsonStructure(BusinessData::structure());

        Event::assertDispatched(BusinessAddedToRoleTree::class);
    });
});
