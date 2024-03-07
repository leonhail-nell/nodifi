<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\Enquiry\Controllers\PrimaryBorrower;

use App\ApplicationForms\Enquiry\Data\Responses\CommercialEntityData;
use App\Models\Application\Application;
use App\Models\Application\Business;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');

    $this->application = Application::factory()
        ->withLoan()
        ->create([
            'owner_user_id' => $this->actor->id,
        ]);

    $this->application->businesses()->saveMany([
        $this->primary = Business::factory()->primaryCompanyBusiness()->withAddress()->create(),
        $this->alternate = Business::factory()->commercialCompany()->withAddress()->create(),
    ]);
});

describe('the change primary borrower endpoint', function () {
    it('authenticates the endpoint', function () {
        patchJson(
            route('api.v2.applications.forms.enquiry.business.make-primary', [
                'application' => $this->application->guid,
                'business' => $this->alternate->id,
            ]))
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        patchJson(
            route('api.v2.applications.forms.enquiry.business.make-primary', [
                'application' => $this->application->guid,
                'business' => $this->alternate->id,
            ]),
            [],
            $this->authenticateAs($this->resolveActor('user'))
        )
            ->assertForbidden();
    });

    it('correctly changes the primary borrower to another commercial entity', function () {
        patchJson(
            route('api.v2.applications.forms.enquiry.business.make-primary', [
                'application' => $this->application->guid,
                'business' => $this->alternate->id,
            ]),
            [],
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(CommercialEntityData::class)
                    ->and($response->json())
                    ->id->toBe($this->alternate->id);

                $this->application->refresh();
                expect($this->application)
                    ->primaryBusiness()->id->toBe($this->alternate->id);
            });
    });
});
