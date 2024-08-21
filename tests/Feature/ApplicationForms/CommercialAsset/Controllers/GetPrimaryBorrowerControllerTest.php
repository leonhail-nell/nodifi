<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommercialAsset\Controllers;

use App\ApplicationForms\CommercialAsset\PrimaryBorrower\Http\Controllers\GetPrimaryBorrowerController;
use App\ApplicationForms\Data\Responses\BusinessData;
use App\Models\Application\Application;
use App\Models\Application\Business;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    Passport::actingAs($this->actor = $this->resolveActor('user'));

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor,
    ]);
});

describe(GetPrimaryBorrowerController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        getJson(
            route('api.v2.applications.forms.commercial-asset.primary-borrower.index', [
                'application' => $this->application->guid,
            ])
        )
            ->assertForbidden();
    });

    it('returns 404 for no primary borrower', function () {
        getJson(
            route('api.v2.applications.forms.commercial-asset.primary-borrower.index', [
                'application' => $this->application->guid,
            ])
        )
            ->assertNotFound();
    });

    it('returns primary borrower', function () {
        $this->application->businesses()->save(
            Business::factory()->primaryCompanyBusiness()->withAddress()->create()
        );

        getJson(
            route('api.v2.applications.forms.commercial-asset.primary-borrower.index', [
                'application' => $this->application->guid,
            ])
        )
            ->assertOk()
            ->assertJsonStructure(BusinessData::structure());
    });
});
