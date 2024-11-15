<?php

declare(strict_types=1);

use App\Actions\Applications\InviteApplicant;
use App\Events\Application\Invited;
use App\Events\Services\TriggeredService;
use App\Http\Helpers\Auth\ResetPasswordProcess;
use App\Mail\SendMail;
use App\Models\Application\Application;
use App\Nodifi\Facades\SmsSender;
use App\User;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Applications');

it('invites an applicant', function () {
    Mail::fake();
    SmsSender::fake();
    Event::fake([TriggeredService::class, Invited::class]);

    $application = $this->app->get(InviteApplicant::class)->__invoke(
        Application::factory()->guest()->create(),
        'applicant@email.com'
    );

    Event::assertDispatched(Invited::class,
        fn (Invited $e) => $e->application->is($application)
            && $e->user->is(User::firstWhere('email', 'applicant@email.com'))
    );

    Mail::assertSent(SendMail::class, function ($mail) use ($application) {
        return $mail
            ->assertSeeInHtml('Please click the button below to get started. The link will expire in 24 hours.')
            ->assertSeeInHtml($application->guid);
    });

    SmsSender::assertNothingSent();
});

it('creates a new user', function () {
    Mail::fake();
    SmsSender::fake();
    Event::fake([TriggeredService::class, Invited::class]);

    $this->app->get(InviteApplicant::class)->__invoke(
        Application::factory()->guest()->create(),
        'applicant@email.com'
    );

    expect(User::firstWhere('email', 'applicant@email.com'))
        ->active->toBeOne()
        ->is_invited_applicant->toBeTrue();
});

it('reuses an existing user', function () {
    Mail::fake();
    SmsSender::fake();
    Event::fake([TriggeredService::class, Invited::class]);

    User::factory()->active()->create([
        'email' => 'applicant@email.com',
    ]);

    app(InviteApplicant::class)->__invoke(
        Application::factory()->guest()->create(),
        'applicant@email.com'
    );

    Event::assertDispatched(Invited::class,
        fn (Invited $e) => $e->user->is(User::firstWhere('email', 'applicant@email.com'))
    );

    expect(User::firstWhere('email', 'applicant@email.com'))
        ->active->toBeOne()
        ->is_invited_applicant->toBeFalse();
});

it('allows the newly created user to reset their password up to 24 hours after the invite is sent', function () {
    $this->travelTo('2024-01-01 00:00:00');

    Mail::fake();
    SmsSender::fake();
    Event::fake([TriggeredService::class, Invited::class]);

    app(InviteApplicant::class)->__invoke(
        Application::factory()->guest()->create(),
        'applicant@email.com'
    );

    // Pull the password reset token out of the email.
    $token = '';
    Mail::assertSent(SendMail::class, function (SendMail $mail) use (&$token) {
        $token = $mail->data->body['token'];

        return $mail
            ->assertSeeInHtml('Please click the button below to get started. The link will expire in 24 hours.');
    });

    $this->travelTo('2024-01-01 23:59:59');

    expect(app(ResetPasswordProcess::class)->checkTokenExists(
        user: $user = User::firstWhere('email', 'applicant@email.com'),
        token: $token,
    ))->toBeTrue();

    $this->travelTo('2024-01-02 00:00:01');

    expect(app(ResetPasswordProcess::class)->checkTokenExists(
        user: $user,
        token: $token,
    ))->toBeFalse();
});

it('allows an existing user to reset their password up to one hour after the invite is sent', function () {
    $this->travelTo('2024-01-01 00:00:00');

    Mail::fake();
    SmsSender::fake();
    Event::fake([TriggeredService::class, Invited::class]);

    User::factory()->active()->create([
        'email' => 'applicant@email.com',
    ]);

    app(InviteApplicant::class)->__invoke(
        Application::factory()->guest()->create(),
        'applicant@email.com'
    );

    // Pull the password reset token out of the email.
    $token = '';
    Mail::assertSent(SendMail::class, function (SendMail $mail) use (&$token) {
        $token = $mail->data->body['token'];

        return $mail
            ->assertSeeInHtml('Please click the button below to get started. The link will expire in one hour.');
    });

    $this->travelTo('2024-01-01 00:59:59');

    expect(app(ResetPasswordProcess::class)->checkTokenExists(
        user: $user = User::firstWhere('email', 'applicant@email.com'),
        token: $token,
    ))->toBeTrue();

    $this->travelTo('2024-01-01 01:00:01');

    expect(app(ResetPasswordProcess::class)->checkTokenExists(
        user: $user,
        token: $token,
    ))->toBeFalse();
});
