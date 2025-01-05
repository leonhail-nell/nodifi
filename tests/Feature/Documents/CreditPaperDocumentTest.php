<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CreditPapers\Controllers;

use App\Actions\Applications\Templates\CreateCommercialLendingApplication;
use App\ApplicationForms\CreditPapers\Actions\SyncReportData;
use App\Box\Jobs\CreateFoldersForApplication;
use App\Data\CommercialScenarios\FacilityData;
use App\Documents\CreditPaperDocument;
use App\Documents\Documents;
use App\Http\Requests\Pages\Applications\CreateApplicationTemplateRequest;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenarioEntity;
use App\Models\Application\CreditPaper;
use Database\Seeders\Tests\Applications\CommercialLendingSeeder;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Storage;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    Storage::fake();

    Bus::fake([
        CreateFoldersForApplication::class,
    ]);

    $this->documents = app(Documents::class);
});

describe(CreditPaperDocument::class, function () {
    it('generates from a fully populated application', function () {
        $this->seed(CommercialLendingSeeder::class);
        $creditPaper = Application::first()->creditPapers->first();

        $document = new CreditPaperDocument($creditPaper);

        $this
            ->documents
            ->generatePdf($document)
            ->save('full-commercial-lending-application.pdf');

        Storage::assertExists('full-commercial-lending-application.pdf');
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('generates from an empty commercial lending application', function () {
        $user = $this->resolveActor('admin');

        $emptyApplication = app(CreateCommercialLendingApplication::class)->__invoke(CreateApplicationTemplateRequest::create('', parameters: [
            'owner_user_id' => $user->id,
            'group_id' => $user->groups->first()->id,
        ]));

        // Add a valid credit paper.
        $emptyApplication->creditPapers()->save(
            $creditPaper = CreditPaper::factory()->create()
        );
        app(SyncReportData::class)->__invoke($creditPaper);

        $document = new CreditPaperDocument($creditPaper);

        $this
            ->documents
            ->generatePdf($document)
            ->save('empty-commercial-lending-application.pdf');

        Storage::assertExists('empty-commercial-lending-application.pdf');
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('generates with empty facilities', function () {
        $this->seed(CommercialLendingSeeder::class);

        $application = Application::first();

        $creditPaper = $application->creditPapers->first();

        CommercialScenarioEntity::first()->update([
            'facilities' => [
                new FacilityData(
                    key: 'F1',
                    product: null,
                    lender: '',
                    existingLoan: null,
                    existingRepayment: null,
                    proposedLoan: null,
                    proposedRepayment: null,
                    securedBy: [],
                ),
            ],
        ]);

        $document = new CreditPaperDocument($creditPaper);

        $this
            ->documents
            ->generatePdf($document)
            ->save('commercial-lending-application-with-empty-facility.pdf');

        Storage::assertExists('commercial-lending-application-with-empty-facility.pdf');
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );
});
