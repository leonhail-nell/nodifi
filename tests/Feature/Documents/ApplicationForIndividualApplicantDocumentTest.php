<?php

declare(strict_types=1);

use App\Documents\ApplicationForIndividualApplicantDocument;
use App\Documents\Documents;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\View\Components\Applications\ApplicationForBusinessSummary;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Documents');

it('rejects applications that are not an individual applicant type', function () {
    $application = Application::factory()->commercialEntity()->create([
        'guid' => '1234',
    ]);

    new ApplicationForIndividualApplicantDocument($application);
})
    ->throws(
        exception: RuntimeException::class,
        exceptionMessage: 'Cannot generate an individual application pdf from application `1234` as it has a `businesses` applicant type.'
    )
    ->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

it('generates a pdf with an individual applicant type', function () {
    Storage::fake();

    $application = Application::factory()->consumerIndividual()->create();

    app(Documents::class)
        ->generatePdf(new ApplicationForIndividualApplicantDocument($application))
        ->save('test.pdf');
})
    ->throwsNoExceptions()
    ->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

it('generates a pdf with an empty application', function () {
    Storage::fake();

    $application = Application::factory()->withLoan()->create();

    AddApplicationPart::make($application)
        ->add(Person::factory()->create())
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    app(Documents::class)
        ->generatePdf(new ApplicationForIndividualApplicantDocument($application))
        ->save('test.pdf');
})
    ->throwsNoExceptions()
    ->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

it('uses the correct name for a sole trader application', function () {
    $application = Application::factory()->commercialSoleTrader()->create()->refresh();

    $data = app(ApplicationForBusinessSummary::class, [
        'application' => $application,
    ])->render()->getData();

    expect($data['applicantName'])->toBe($application->primaryApplicant()->name);
});
