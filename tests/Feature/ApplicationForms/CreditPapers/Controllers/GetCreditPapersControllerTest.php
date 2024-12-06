<?php

declare(strict_types=1);

use App\ApplicationForms\CreditPapers\Controllers\GetCreditPapersController;
use App\Models\Application\Application;
use App\Models\Application\CreditPaper;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    CreditPaper::factory()->times(2)->create();

    Date::setTestNow('2020-02-02');

    $this->application = Application::factory()->withLoan()->create();

    $this->application->owner()->associate($this->actor)->save();
});

describe(GetCreditPapersController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        getJson(
            uri: route('api.v2.applications.forms.credit-papers.index', [
                'application' => $this->application->guid,
            ]),
            headers: $this->authenticateAsActor()
        )->assertForbidden();
    });

    it('returns structured data', function () {
        $this->application->creditPapers()->save(
            CreditPaper::factory()->withReportData()->make()
        );

        getJson(
            uri: route('api.v2.applications.forms.credit-papers.index', [
                'application' => $this->application->guid,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))->toHaveCount(1));
    });
});
