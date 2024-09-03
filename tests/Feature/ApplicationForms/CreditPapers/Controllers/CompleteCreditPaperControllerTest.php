<?php

declare(strict_types=1);

use App\ApplicationForms\CreditPapers\Controllers\CompleteCreditPaperController;
use App\Documents\Enums\PdfGenerator;
use App\Models\Application\Application;
use Database\Seeders\Tests\Applications\CommercialLendingSeeder;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\MocksPdfGenerator;
use Tests\TenantedTestCase;

use function Pest\Laravel\putJson;

uses(TenantedTestCase::class, MocksPdfGenerator::class)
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
            'credit-paper-pdf/%s/%s - %s - %s.pdf',
            $this->application->guid,
            'Smith Scaffolding',
            'Proposal for increasing overdraft facility',
            $this->creditPaper->id,
        ));
    })->skip(
        conditionOrMessage: fn () => getenv('GITHUB_ACTIONS') === 'true' || config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('truncates the path name so pdfs with large application names can still be saved', function () {
        Storage::fake();

        $this->mockPdfGeneratorWithNoContent(PdfGenerator::LaravelPdf);

        // A large business name
        $this->application->primaryBusiness()->business_legal_name =
            'Roby May Guilfoyle ATFT G.S Hollands & R.M Guilfoyle Family Trust, Hannah Vicki Hollands ATFT HH & JD Family Trust, Dymathy Jeanette Hollands ATFT G&D Hollands Family Trust';

        $this->application->primaryBusiness()->save();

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
            'credit-paper-pdf/%s/%s - %s - %s.pdf',
            $this->application->guid,
            'Roby May Guilfoyle ATFT G.S Hollands & R.M Guilfoyle Family Trus',
            'Proposal for increasing overdraft facility',
            $this->creditPaper->id,
        ));
    })->skip(
        conditionOrMessage: fn () => getenv('GITHUB_ACTIONS') === 'true' || config('puppeteer.skip_pdf_generation') === true,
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
