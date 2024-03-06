<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\Enquiry\Controllers;

use App\ApplicationForms\Enquiry\Data\Responses\EnquiryData;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialEnquiry;
use App\Models\Application\Person;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');

    $this->application = Application::factory()
        ->create([
            'owner_user_id' => $this->actor->id,
        ]);

    $this->application->businesses()->save(
        Business::factory()->primaryCompanyBusiness()->withAddress()->create()
    );

    $this->application->people()->save(
        Person::factory()->withCurrentOccupancy()->keyContact()->create()
    );

    $this->application->commercialEnquiry()->save(
        CommercialEnquiry::factory()->forPrimaryBank()->make()
    );
});

describe('the get application enquiry endpoint', function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.applications.forms.enquiry.index', $this->application->guid))
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        getJson(
            route('api.v2.applications.forms.enquiry.index', $this->application->guid),
            $this->authenticateAs($this->resolveActor('user'))
        )
            ->assertForbidden();
    });

    it('returns json in the correct format', function () {
        getJson(
            route('api.v2.applications.forms.enquiry.index', $this->application->guid),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(EnquiryData::class)
                    ->and($response->json())
                    ->id->toBe($this->application->id)
                    ->applicationGuid->toBe($this->application->guid);
            });
    });
});
