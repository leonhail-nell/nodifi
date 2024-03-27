<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CreditPapers\Controllers;

use App\ApplicationForms\CreditPapers\Controllers\GetCreditPapersController;
use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperData;
use App\Models\Application\Application;
use App\Models\Application\CreditPaper;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    Date::setTestNow('2020-02-02');

    $this->application = Application::factory()->create([
        'owner_user_id' => $this->resolveActor('user'),
    ]);
});

describe(GetCreditPapersController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        postJson(
            uri: route('api.v2.applications.forms.credit-papers.store', [
                'application' => $this->application->guid,
            ]),
            headers: $this->authenticateAsActor()
        )->assertForbidden();
    });

    it('creates an empty credit paper', function () {
        postJson(
            uri: route('api.v2.applications.forms.credit-papers.store', [
                'application' => $this->application->guid,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertCreated()
            ->tap(function ($response) {
                expect($response->json())
                    ->name->toBe('')
                    ->isDraft->toBeTrue()
                    ->generatedAt->toBeNull()
                    ->createdAt->toBe(Date::now()->format(DATE_ATOM))
                    ->updatedAt->toBe(Date::now()->format(DATE_ATOM));

                expect($response->json('reportData'))
                    ->documentSetup->introduction->not->toBeNull()
                    ->documentSetup->businessBackground->not->toBeNull()
                    ->documentSetup->managementExperience->not->toBeNull()
                    ->businessAndFacility->hasBusinessStructureTree->not->toBeNull()
                    ->businessAndFacility->consolidatedGroup->hasScorecard->not->toBeNull()
                    ->businessAndFacility->consolidatedGroup->hasAnnualisedDataComments->not->toBeNull()
                    ->businessAndFacility->consolidatedGroup->hasFinancialAnalysis->not->toBeNull()
                    ->businessAndFacility->businesses->toHaveCount(0)
                    ->annexures->calculators->toHaveCount(0)
                    ->annexures->people->toHaveCount(0);

                expect($response)->toHaveDataStructure(CreditPaperData::class);
            });

        expect(CreditPaper::count())->toBeOne();
    });
});
