<?php

declare(strict_types=1);

use App\Models\Application\Application;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

it('returns a document for no payload', function () {
    Storage::fake();
    Date::setTestNow('2022-06-24');
    Passport::actingAs($actor = test()->resolveActor('user'));

    $application = Application::factory()
        ->owned($actor)
        ->consumerIndividualNbs()
        ->create();

    postJson(route('api.v2.applications.enablement.print-individual-application.store', [
        'application' => $application->guid,
    ]))
        ->assertCreated()
        ->assertJson([
            'uri' => asset(vsprintf('application-pdf/%s/application-20220624.pdf', [
                $application->guid,
            ])),
        ]);
})->skip(
    conditionOrMessage: fn () => getenv('GITHUB_ACTIONS') === 'true' || config('puppeteer.skip_pdf_generation') === true,
    message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
);

it('validates the applicant type', function () {
    Storage::fake();
    Date::setTestNow('2022-06-24');
    Passport::actingAs($actor = test()->resolveActor('user'));

    $application = Application::factory()
        ->owned($actor)
        ->commercialEntity()
        ->create();

    postJson(route('api.v2.applications.enablement.print-individual-application.store', [
        'application' => $application->guid,
    ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'application',
        ]);

    Storage::assertMissing(vsprintf('application-pdf/%s/application-20220624.pdf', [
        $application->guid,
    ]));
});
