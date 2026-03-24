<?php

declare(strict_types=1);

use App\Actions\Applications\ApplyTemplate;
use App\Events\Application\Template;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Event;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Applications');

it('applies the consumer individual template to an application', function () {
    $application = Application::factory()->create();

    $result = app(ApplyTemplate::class)->__invoke($application, 'ConsumerIndividual');

    expect($result)->toBeInstanceOf(Application::class);

    $application->refresh();

    expect($application)
        ->loan()->exists()->toBeTrue()
        ->parts()->count()->toBeGreaterThan(0);
});

it('returns the application after applying the template', function () {
    $application = Application::factory()->create();

    $result = app(ApplyTemplate::class)->__invoke($application, 'ConsumerIndividual');

    expect($result)
        ->toBeInstanceOf(Application::class)
        ->id->toBe($application->id);
});

it('throws InvalidArgumentException when the template does not exist', function () {
    $application = Application::factory()->create();

    app(ApplyTemplate::class)->__invoke($application, 'NonExistentTemplate');
})->throws(InvalidArgumentException::class, 'Application template `NonExistentTemplate` does not exist.');

it('dispatches the Template event after applying the template', function () {
    Event::fake([Template::class]);

    $application = Application::factory()->create();

    app(ApplyTemplate::class)->__invoke($application, 'ConsumerIndividual');

    Event::assertDispatched(fn (Template $event) => expect($event)
        ->application->is($application)->toBeTrue()
        ->template->toBe('ConsumerIndividual')
    );
});
