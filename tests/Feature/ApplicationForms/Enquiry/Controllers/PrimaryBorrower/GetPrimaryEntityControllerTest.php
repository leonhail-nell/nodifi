<?php

declare(strict_types=1);

use App\ApplicationForms\Data\Responses\BusinessData;
use App\ApplicationForms\Enquiry\Controllers\PrimaryBorrower\GetPrimaryEntityController;
use App\Models\Application\Application;
use App\Models\Application\Business;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $this->application->businesses()->save(
        $this->primaryBorrower = Business::factory()->primaryCompanyBusiness()->withAddress()->create()
    );
});

describe(GetPrimaryEntityController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(
            route('api.v2.applications.forms.enquiry.business.show', [
                'application' => $this->application,
                'business' => $this->primaryBorrower->id,
            ])
        )->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        getJson(
            route('api.v2.applications.forms.enquiry.business.show', [
                'application' => $this->application,
                'business' => $this->primaryBorrower->id,
            ]),
            $this->authenticateAs($this->resolveActor('user_manager'))
        )->assertForbidden();
    });

    it('handles missing business', function () {
        getJson(
            route('api.v2.applications.forms.enquiry.business.show', [
                'application' => $this->application,
                'business' => 'sneaky',
            ]),
            $this->authenticateAsActor()
        )->assertNotFound();
    });

    it('returns key contact data in the correct format', function () {
        getJson(
            route('api.v2.applications.forms.enquiry.business.show', [
                'application' => $this->application,
                'business' => $this->primaryBorrower->id,
            ]),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(BusinessData::class)
                    ->and($response->json())
                    ->id->toBe($this->primaryBorrower->id);
            });
    });
});
