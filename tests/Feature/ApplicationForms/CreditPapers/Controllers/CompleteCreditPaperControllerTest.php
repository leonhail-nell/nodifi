<?php

declare(strict_types=1);

use App\ApplicationForms\CreditPapers\Controllers\CompleteCreditPaperController;
use App\Models\Application\Application;
use Database\Seeders\Tests\Applications\CommercialLendingSeeder;
use Illuminate\Support\Facades\Storage;
use Tests\TenantedTestCase;

use function Pest\Laravel\putJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->seed(CommercialLendingSeeder::class);

    $this->application = Application::first();
    $this->application->owner_user_id = $this->actor->id;
    $this->creditPaper = $this->application->creditPapers->first();

    $this->application->save();
});

describe(CompleteCreditPaperController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        putJson(
            uri: route('api.v2.applications.forms.credit-papers.complete', [
                'application' => $this->application->guid,
                'creditPaper' => $this->creditPaper->id,
            ]),
            headers: $this->authenticateAsActor()
        )->assertForbidden();
    });

    it('completes a credit paper', function () {
        Storage::fake();

        putJson(
            uri: route('api.v2.applications.forms.credit-papers.complete', [
                'application' => $this->application->guid,
                'creditPaper' => $this->creditPaper->id,
            ]),
            headers: $this->authenticateAsActor()
        )->assertOk();

        expect($this->creditPaper->refresh())
            ->isPublished()->toBeTrue()
            ->report_uri->not->toBeEmpty();

        Storage::assertExists(sprintf(
            'credit-paper-pdf/%s/Credit Paper (%s) - %s - %s.pdf',
            $this->application->guid,
            $this->creditPaper->id,
            $this->application->applicationName(),
            trim($this->creditPaper->name, "\n\r\t\v\0."),
        ));
    })->skip(
        conditionOrMessage: getenv('GITHUB_ACTIONS') === 'true' || fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('returns existing credit paper when called again', function () {
        $this->creditPaper->completeWithReportUri('somelocation');

        putJson(
            uri: route('api.v2.applications.forms.credit-papers.complete', [
                'application' => $this->application->guid,
                'creditPaper' => $this->creditPaper->id,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertOk()
            ->assertJsonPath('reportUri', 'http://localhost/tenancy/assets/somelocation');
    });
});
