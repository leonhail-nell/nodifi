<?php

declare(strict_types=1);

use App\ApplicationForms\CreditPapers\Controllers\GetBusinessAndFacilityDetailsController;
use App\ApplicationForms\CreditPapers\Data\Responses\BusinessAndFacilityDetailsData;
use App\Models\Application\Application;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()
        ->withLoan()
        ->withBusinesses()
        ->create([
            'owner_user_id' => $this->actor->id,
        ]);
});

describe(GetBusinessAndFacilityDetailsController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        getJson(
            uri: route('api.v2.applications.forms.credit-papers.business-and-facility-details', [
                'application' => $this->application->guid,
            ]),
            headers: $this->authenticateAsActor()
        )->assertForbidden();
    });

    it('returns the correct data', function () {
        getJson(
            uri: route('api.v2.applications.forms.credit-papers.business-and-facility-details', [
                'application' => $this->application->guid,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($response)
                    ->toHaveDataStructure(BusinessAndFacilityDetailsData::class)
            );
    });
});
