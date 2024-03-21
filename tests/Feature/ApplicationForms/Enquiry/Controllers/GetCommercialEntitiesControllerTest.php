<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\Enquiry\Controllers;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\Models\Application\Application;
use App\Models\Application\Business;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()
        ->create([
            'owner_user_id' => $this->actor->id,
        ]);

    $this->application->businesses()->saveMany([
        $this->primary = Business::factory()->primaryCompanyBusiness()->withAddress()->create(),
        Business::factory()->commercialCompany()->withAddress()->create(),
        Business::factory()->companyPartner()->withAddress()->create(),
        Business::factory()->companyTrustee()->withAddress()->create(),
    ]);
});

describe('the get commercial entities endpoint', function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.applications.forms.enquiry.commercial-entities', $this->application->guid))
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        getJson(
            route('api.v2.applications.forms.enquiry.commercial-entities', $this->application->guid),
            $this->authenticateAs($this->resolveActor('user_manager'))
        )
            ->assertForbidden();
    });

    it('returns json in the correct format', function () {
        getJson(
            route('api.v2.applications.forms.enquiry.commercial-entities', $this->application->guid),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructureInCollection(BusinessData::class)
                    ->and($response->json())
                    ->toHaveCount(3)
                    ->each(fn ($entity) => $entity->id->not->toBe($this->primary->id));
            });
    });
});
