<?php

declare(strict_types=1);

use App\Actions\Applications\Withdraw;
use App\Events\FileNote\Created;
use App\Exceptions\ApplicationException;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Str;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Applications');

beforeEach(function () {
    Event::fake();
});

it('creates a file note', function () {
    $application = Application::factory()
        ->submitted()
        ->targetAssister()
        ->withOwner()
        ->withActiveAssisterSubmissions()
        ->create();

    $message = 'I don\'t want this application anymore.';

    $user = $this->resolveActor('admin');

    $this->app->get(Withdraw::class)->__invoke($application, $user, $message);

    Event::assertDispatched(Created::class, fn ($event) => $event->application->is($application)
        && Str::contains($event->fileNote->sf_comment_body, $message)
        && $event->fileNote->sf_creator_name === $user->username
    );

    expect($application->fileNotes)->toHaveCount(1);
});

it('fails if theres no active assister submission', function () {
    $this->expectException(ApplicationException::class);
    $this->expectExceptionCode(6);

    $application = Application::factory()
        ->submitted()
        ->targetAssister()
        ->withOwner()
        ->create();

    $this->app->get(Withdraw::class)->__invoke(
        $application,
        $this->resolveActor('admin'),
        'test message'
    );
});
