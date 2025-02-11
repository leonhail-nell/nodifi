<?php

declare(strict_types=1);

use App\Events\Application\Invited;
use App\Events\Services\TriggeredService;
use App\Mail\SendMail;
use App\Models\Application\Application;
use App\Nodifi\Facades\SmsSender;
use App\User;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Services');

it('can invite an applicant to an application with schema assertion', function () {
    Mail::fake();
    SmsSender::fake();
    Event::fake([TriggeredService::class, Invited::class]);

    config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

    $application = Application::factory()->guest()->create();

    $userCount = User::count();

    $this
        ->postJson(route('run-service', 'invite'), [
            'data' => [
                'application' => $application->guid,
                'email' => 'michael.dyrynda@nodifi.test',
                'first-name' => 'Michael',
                'last-name' => 'Dyrynda',
                'email-template' => 'tenant-default',
                'redirect-url' => 'http://nodifi.nodificloud.test/some/path?with=parameters',
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk()
        ->assertJsonSchema('schemas/services/invite-to-application.json');

    expect($application->users()->where('email', 'michael.dyrynda@nodifi.test')->exists())->toBeTrue();
    expect(User::count())->toEqual(++$userCount);

    Event::assertNotDispatched(
        TriggeredService::class, fn (TriggeredService $event) => $event->eventName === 'run.invite'
    );

    Event::assertDispatched(Invited::class, function (Invited $event) use ($application) {
        return $event->application->is($application)
            && $event->user->is(User::firstWhere('email', 'michael.dyrynda@nodifi.test'));
    });

    Mail::assertSent(SendMail::class);
    SmsSender::assertNothingSent();
});
