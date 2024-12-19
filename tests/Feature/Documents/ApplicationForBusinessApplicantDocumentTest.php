<?php

declare(strict_types=1);

use App\Documents\ApplicationForBusinessApplicantDocument;
use App\Documents\DataTransferObjects\ApplicationForBusiness\ConfigData;
use App\Documents\Documents;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Documents');

it('rejects applications that are not a business applciant type', function () {
    $application = Application::factory()->consumerJoint()->create([
        'guid' => '1234',
    ]);

    new ApplicationForBusinessApplicantDocument($application, ConfigData::defaults($application));
})
    ->throws(
        exception: RuntimeException::class,
        exceptionMessage: 'Cannot generate a business application pdf from application `1234` as it has a `people` applicant type.'
    )
    ->skip(
        conditionOrMessage: fn () => getenv('GITHUB_ACTIONS') === 'true' || config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

it('generates a pdf with a business applicant type', function () {
    Storage::fake();

    $application = Application::factory()->commercialEntity()->create();

    app(Documents::class)
        ->generatePdf(new ApplicationForBusinessApplicantDocument($application, ConfigData::defaults($application)))
        ->save('test.pdf');
})
    ->throwsNoExceptions()
    ->skip(
        conditionOrMessage: fn () => getenv('GITHUB_ACTIONS') === 'true' || config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

it('generates a pdf with an empty application', function () {
    Storage::fake();

    $application = Application::factory()->withLoan()->create();

    AddApplicationPart::make($application)
        ->add(Business::factory()->create([
            'kind_id' => Kinds\Business::company()->value,
        ]))
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    app(Documents::class)
        ->generatePdf(new ApplicationForBusinessApplicantDocument($application, ConfigData::defaults($application)))
        ->save('test.pdf');
})
    ->throwsNoExceptions()
    ->skip(
        conditionOrMessage: fn () => getenv('GITHUB_ACTIONS') === 'true' || config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );
