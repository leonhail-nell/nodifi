<?php

declare(strict_types=1);

use App\Crm\Actions\SendApplicationAssignedNotification;
use App\Crm\Notifications\ApplicationAssigned;
use App\Models\Application\Application;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('will not notify if the assignee is not a new crm user', function () {
    Notification::fake();

    $broker = User::factory()
        ->afx()
        ->create();

    $application = Application::factory()
        ->owned($broker)
        ->create();

    app(SendApplicationAssignedNotification::class)->__invoke(
        application: $application,
    );

    Notification::assertNothingSent();
});

it('will not notify if the assignee is the assigner', function () {
    Notification::fake();

    $broker = User::factory()
        ->afx()
        ->create();

    $application = Application::factory()
        ->owned($broker)
        ->create();

    app(SendApplicationAssignedNotification::class)->__invoke(
        application: $application,
        assignedBy: $broker
    );

    Notification::assertNothingSent();
});

it('sends a notification', function () {
    Notification::fake();

    $broker = User::factory()
        ->newcrm()
        ->create();

    $application = Application::factory()
        ->owned($broker)
        ->create();

    app(SendApplicationAssignedNotification::class)->__invoke(
        application: $application,
    );

    Notification::assertSentTo($broker, ApplicationAssigned::class);
});
