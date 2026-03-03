<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Nodifi\Services\AppTemplateService;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Services');

it('applies the consumer individual template to an application', function () {
    $application = Application::factory()->create();

    AppTemplateService::makeTemplate($application, 'ConsumerIndividual');

    $application->refresh();

    // After the template runs the application has a loan and at least one part
    expect($application->loan()->exists())->toBeTrue();
    expect($application->parts()->count())->toBeGreaterThan(0);
});

it('throws InvalidArgumentException when the template does not exist', function () {
    $application = Application::factory()->create();

    AppTemplateService::makeTemplate($application, 'NonExistentTemplate');
})->throws(InvalidArgumentException::class, 'Application template `NonExistentTemplate` does not exist.');

// NOTE: The Template event is fired by AppTemplateService::runService() — the old service
// infrastructure being replaced by the ApplyTemplate Action. The event assertion belongs in
// the ApplyTemplate Action test (Phase 6), not here. When ApplyTemplate is written it MUST
// dispatch App\Events\Application\Template after calling makeTemplate().
