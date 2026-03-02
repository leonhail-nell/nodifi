<?php

declare(strict_types=1);

use App\Events\Application\Invited;
use App\Events\Services\TriggeredService;
use App\Exceptions\InviteApplicantException;
use App\Mail\SendMail;
use App\Models\Application\Application;
use App\Nodifi\Facades\SmsSender;
use App\Nodifi\Service;
use App\Nodifi\Services\InviteApplicantService;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Laravel\Passport\Passport;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksSnowflakes::class,
)->group('Services');

beforeEach(function () {
    Service::$routeName = 'invite';
    Service::$request = Request::create('/');
});

it('can invite an applicant to an application', function () {
    Mail::fake();
    SmsSender::fake();
    Event::fake([TriggeredService::class, Invited::class]);

    config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

    $application = Application::factory()->guest()->create();

    $userCount = User::count();

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);
    Service::$request->setUserResolver(fn () => $admin);

    $service = new InviteApplicantService([
        'data' => [
            'application' => $application->guid,
            'email' => 'michael.dyrynda@nodifi.test',
            'first-name' => 'Michael',
            'last-name' => 'Dyrynda',
            'email-template' => 'tenant-default',
            'redirect-url' => 'http://nodifi.nodificloud.test/some/path?with=parameters',
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);
    $this->assertSame('michael.dyrynda@nodifi.test', $service->responseData['data']['email']);
    $this->assertSame($application->getKey(), $service->responseData['data']['application']);

    expect($application->users()->where('email', 'michael.dyrynda@nodifi.test')->exists())->toBeTrue();
    expect(User::count())->toEqual(++$userCount);

    Event::assertNotDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.invite'
    );

    Event::assertDispatched(Invited::class, function (Invited $e) use ($application) {
        return $e->application->is($application)
            && $e->user->is(User::firstWhere('email', 'michael.dyrynda@nodifi.test'));
    });

    Mail::assertSent(SendMail::class);

    SmsSender::assertNothingSent();
});

it('can invite an applicant to an application with no first name', function () {
    Mail::fake();
    SmsSender::fake();
    Event::fake([TriggeredService::class, Invited::class]);

    $application = Application::factory()->create();

    $userCount = User::count();

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);
    Service::$request->setUserResolver(fn () => $admin);

    $service = new InviteApplicantService([
        'data' => [
            'application' => $application->guid,
            'email' => 'michael.dyrynda@nodifi.test',
            'last-name' => 'Dyrynda',
            'email-template' => 'tenant-default',
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);
    $this->assertSame('michael.dyrynda@nodifi.test', $service->responseData['data']['email']);
    $this->assertSame($application->getKey(), $service->responseData['data']['application']);

    expect($application->users()->where('email', 'michael.dyrynda@nodifi.test')->exists())->toBeTrue();
    expect(User::count())->toEqual(++$userCount);

    Event::assertNotDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.invite'
    );

    Event::assertDispatched(Invited::class, function (Invited $e) use ($application) {
        return $e->application->is($application)
            && $e->user->is(User::firstWhere('email', 'michael.dyrynda@nodifi.test'));
    });

    Mail::assertSent(SendMail::class);

    SmsSender::assertNothingSent();
});

it('can invite an applicant to an application with no last name', function () {
    Mail::fake();
    SmsSender::fake();
    Event::fake([TriggeredService::class, Invited::class]);

    $application = Application::factory()->create();

    $userCount = User::count();

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);
    Service::$request->setUserResolver(fn () => $admin);

    $service = new InviteApplicantService([
        'data' => [
            'application' => $application->guid,
            'email' => 'michael.dyrynda@nodifi.test',
            'first-name' => 'Michael',
            'email-template' => 'tenant-default',
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);
    $this->assertSame('michael.dyrynda@nodifi.test', $service->responseData['data']['email']);
    $this->assertSame($application->getKey(), $service->responseData['data']['application']);

    expect($application->users()->where('email', 'michael.dyrynda@nodifi.test')->exists())->toBeTrue();
    expect(User::count())->toEqual(++$userCount);

    Event::assertNotDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.invite'
    );

    Event::assertDispatched(Invited::class, function (Invited $e) use ($application) {
        return $e->application->is($application)
            && $e->user->is(User::firstWhere('email', 'michael.dyrynda@nodifi.test'));
    });

    Mail::assertSent(SendMail::class);
    SmsSender::assertNothingSent();
});

it('can invite an applicant to an application with no name', function () {
    Mail::fake();
    SmsSender::fake();
    Event::fake([TriggeredService::class, Invited::class]);

    $application = Application::factory()->guest()->create();

    $userCount = User::count();

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);
    Service::$request->setUserResolver(fn () => $admin);

    $service = new InviteApplicantService([
        'data' => [
            'application' => $application->guid,
            'email' => 'michael.dyrynda@nodifi.test',
            'email-template' => 'tenant-default',
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);
    $this->assertSame('michael.dyrynda@nodifi.test', $service->responseData['data']['email']);
    $this->assertSame($application->getKey(), $service->responseData['data']['application']);

    expect($application->users()->where('email', 'michael.dyrynda@nodifi.test')->exists())->toBeTrue();
    expect(User::count())->toEqual(++$userCount);

    Event::assertNotDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.invite'
    );

    Event::assertDispatched(Invited::class, function (Invited $e) use ($application) {
        return $e->application->is($application)
            && $e->user->is(User::firstWhere('email', 'michael.dyrynda@nodifi.test'));
    });

    Mail::assertSent(SendMail::class);
    SmsSender::assertNothingSent();
});

it('does not create a new user for an existing user', function () {
    Mail::fake();
    SmsSender::fake();
    Event::fake([TriggeredService::class, Invited::class]);

    $application = Application::factory()->guest()->create();

    User::factory()->active()->create([
        'email' => 'michael.dyrynda@nodifi.test',
    ]);

    $userCount = User::count();

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);
    Service::$request->setUserResolver(fn () => $admin);

    $service = new InviteApplicantService([
        'data' => [
            'application' => $application->guid,
            'email' => 'michael.dyrynda@nodifi.test',
            'email-template' => 'tenant-default',
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);
    $this->assertSame('michael.dyrynda@nodifi.test', $service->responseData['data']['email']);
    $this->assertSame($application->getKey(), $service->responseData['data']['application']);

    expect($application->users()->where('email', 'michael.dyrynda@nodifi.test')->exists())->toBeTrue();
    expect(User::count())->toEqual($userCount);

    Event::assertNotDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.invite'
    );

    Event::assertDispatched(Invited::class, function (Invited $e) use ($application) {
        return $e->application->is($application)
            && $e->user->is(User::firstWhere('email', 'michael.dyrynda@nodifi.test'));
    });

    Mail::assertSent(SendMail::class);
    SmsSender::assertNothingSent();
});

it('does create a new user for an existing user that is inactive', function () {
    Mail::fake();
    SmsSender::fake();
    Event::fake([TriggeredService::class, Invited::class]);

    $application = Application::factory()->guest()->create();

    User::factory()->inactive()->create([
        'email' => 'michael.dyrynda@nodifi.test',
    ]);

    $userCount = User::count();

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);
    Service::$request->setUserResolver(fn () => $admin);

    $service = new InviteApplicantService([
        'data' => [
            'application' => $application->guid,
            'email' => 'michael.dyrynda@nodifi.test',
            'email-template' => 'tenant-default',
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);
    $this->assertSame('michael.dyrynda@nodifi.test', $service->responseData['data']['email']);
    $this->assertSame($application->getKey(), $service->responseData['data']['application']);

    expect($application->users()->where('email', 'michael.dyrynda@nodifi.test')->exists())->toBeTrue();
    expect(User::count())->toEqual(++$userCount);

    Event::assertNotDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.invite'
    );

    Event::assertDispatched(Invited::class, function (Invited $e) use ($application) {
        return $e->application->is($application)
            && $e->user->is(User::firstWhere([
                'email' => 'michael.dyrynda@nodifi.test',
                'active' => 1,
            ]));
    });

    Mail::assertSent(SendMail::class);
    SmsSender::assertNothingSent();
});

it('requires an application to send an invite', function () {
    Mail::fake();
    SmsSender::fake();
    Event::fake([TriggeredService::class, Invited::class]);

    $service = new InviteApplicantService([
        'data' => [
            'email' => 'michael.dyrynda@nodifi.test',
            'email-template' => 'tenant-default',
        ],
    ], false);

    try {
        $service->run();
        $this->fail('Expected InviteApplicantException');
    } catch (InviteApplicantException $e) {
        expect($e->validator->errors()->keys())->toContain('application');
    }

    Event::assertNotDispatched(TriggeredService::class);
    Event::assertNotDispatched(Invited::class);

    Mail::assertNotSent(SendMail::class);
    SmsSender::assertNothingSent();
});

it('requires an email to send an invite', function () {
    Mail::fake();
    SmsSender::fake();
    Event::fake([TriggeredService::class, Invited::class]);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    $service = new InviteApplicantService([
        'data' => [
            'application' => $application->guid,
            'email' => 'michael.dyrynda@nodifi.com.au',
        ],
    ], false);

    try {
        $service->run();
        $this->fail('Expected InviteApplicantException');
    } catch (InviteApplicantException $e) {
        expect($e->validator->errors()->keys())->toContain('email-template');
    }

    Event::assertNotDispatched(TriggeredService::class);
    Event::assertNotDispatched(Invited::class);

    Mail::assertNotSent(SendMail::class);
    SmsSender::assertNothingSent();
});

it('disallows inviting an applicant to an application the user cannot access', function () {
    Mail::fake();
    SmsSender::fake();
    Event::fake([TriggeredService::class, Invited::class]);

    $application = Application::factory()->owned()->create();

    $user = $this->resolveActor('user');
    Passport::actingAs($user);
    Service::$request->setUserResolver(fn () => $user);

    $service = new InviteApplicantService([
        'data' => [
            'application' => $application->guid,
            'email' => 'michael.dyrynda@nodifi.test',
            'email-template' => 'tenant-default',
        ],
    ], false);

    $service->run();

    $this->assertSame(403, $service->responseStatus);

    Event::assertNotDispatched(TriggeredService::class);
    Event::assertNotDispatched(Invited::class);

    expect($application->users()->where('email', 'michael.dyrynda@nodifi.test')->doesntExist())->toBeTrue();

    Mail::assertNotSent(SendMail::class);
    SmsSender::assertNothingSent();
});

it('requires a valid application', function () {
    Mail::fake();
    SmsSender::fake();
    Event::fake([TriggeredService::class, Invited::class]);

    $application = Application::factory()->owned()->create();

    $service = new InviteApplicantService([
        'data' => [
            'application' => 'willnotexist',
            'email' => 'michael.dyrynda@nodifi.test',
            'email-template' => 'tenant-default',
        ],
    ], false);

    try {
        $service->run();
        $this->fail('Expected InviteApplicantException');
    } catch (InviteApplicantException $e) {
        expect($e->validator->errors()->keys())->toContain('application');
    }

    Event::assertNotDispatched(TriggeredService::class);
    Event::assertNotDispatched(Invited::class);

    expect($application->users()->where('email', 'michael.dyrynda@nodifi.test')->doesntExist())->toBeTrue();

    Mail::assertNotSent(SendMail::class);
    SmsSender::assertNothingSent();
});

it('sends the applicant invitation email', function () {
    $this->setSnowflakeWorkerId(31);

    Mail::fake();
    SmsSender::fake();

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->guest()->create();

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);
    Service::$request->setUserResolver(fn () => $admin);

    $service = new InviteApplicantService([
        'data' => [
            'application' => $application->guid,
            'email' => 'michael.dyrynda@nodifi.test',
            'first-name' => 'Michael',
            'last-name' => 'Dyrynda',
            'email-template' => 'tenant-default',
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);
    $this->assertSame('michael.dyrynda@nodifi.test', $service->responseData['data']['email']);
    $this->assertSame($application->getKey(), $service->responseData['data']['application']);

    Mail::assertSent(SendMail::class, function (SendMail $mail) {
        return $mail->hasTo('michael.dyrynda@nodifi.test')
            && is_null(data_get($mail, 'data.body.url'));
    });

    expect($application->users()->where('email', 'michael.dyrynda@nodifi.test')->exists())->toBeTrue();

    SmsSender::assertNothingSent();
});

it('disallows poisoning of the redirect url', function () {
    Mail::fake();
    SmsSender::fake();

    config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->guest()->create();

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);
    Service::$request->setUserResolver(fn () => $admin);

    $service = new InviteApplicantService([
        'data' => [
            'application' => $application->guid,
            'email' => 'michael.dyrynda@nodifi.test',
            'first-name' => 'Michael',
            'last-name' => 'Dyrynda',
            'email-template' => 'tenant-default',
            'redirect-url' => 'https://another-tenant.nodifi.test',
        ],
    ], false);

    try {
        $service->run();
        $this->fail('Expected InviteApplicantException');
    } catch (InviteApplicantException $e) {
        expect($e->validator->errors()->keys())->toContain('redirect-url');
    }

    Mail::assertNotSent(SendMail::class, fn (SendMail $mail) => $mail->hasTo('michael.dyrynda@nodifi.test'));

    expect($application->users()->where('email', 'michael.dyrynda@nodifi.test')->doesntExist())->toBeTrue();

    SmsSender::assertNothingSent();
});

it('allows a valid redirect url', function () {
    Mail::fake();
    SmsSender::fake();

    config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->guest()->create();

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);
    Service::$request->setUserResolver(fn () => $admin);

    $service = new InviteApplicantService([
        'data' => [
            'application' => $application->guid,
            'email' => 'michael.dyrynda@nodifi.test',
            'first-name' => 'Michael',
            'last-name' => 'Dyrynda',
            'email-template' => 'tenant-default',
            'redirect-url' => 'https://nodifi.nodificloud.test/some/path',
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);

    Mail::assertSent(SendMail::class, function (SendMail $mail) use ($application) {
        return $mail->hasTo('michael.dyrynda@nodifi.test')
            && Str::startsWith(data_get($mail, 'data.body.url'), "https://nodifi.nodificloud.test/some/path?app={$application->guid}&token=");
    });

    expect($application->users()->where('email', 'michael.dyrynda@nodifi.test')->exists())->toBeTrue();

    SmsSender::assertNothingSent();
});

it('requires sms or email template defined', function () {
    Mail::fake();
    SmsSender::fake();
    Event::fake([TriggeredService::class, Invited::class]);

    $application = Application::factory()->guest()->create();

    $service = new InviteApplicantService([
        'data' => [
            'application' => $application->guid,
            'email' => 'joy.tapar@nodifi.test',
        ],
    ], false);

    try {
        $service->run();
        $this->fail('Expected InviteApplicantException');
    } catch (InviteApplicantException $e) {
        expect($e->validator->errors()->keys())->toContain('email-template');
        expect($e->validator->errors()->keys())->toContain('sms-template');
    }

    Event::assertNotDispatched(TriggeredService::class);
    Event::assertNotDispatched(Invited::class);

    Mail::assertNotSent(SendMail::class);
    SmsSender::assertNothingSent();
});

it('requires mobile phone if sms template has value', function () {
    Mail::fake();
    SmsSender::fake();
    Event::fake([TriggeredService::class, Invited::class]);

    $application = Application::factory()->guest()->create();

    $service = new InviteApplicantService([
        'data' => [
            'application' => $application->guid,
            'email' => 'michael.dyrynda@nodifi.test',
            'sms-template' => 'tenant-default',
            'mobile-phone' => null,
        ],
    ], false);

    try {
        $service->run();
        $this->fail('Expected InviteApplicantException');
    } catch (InviteApplicantException $e) {
        expect($e->validator->errors()->keys())->toContain('mobile-phone');
    }

    Event::assertNotDispatched(TriggeredService::class);
    Event::assertNotDispatched(Invited::class);

    Mail::assertNotSent(SendMail::class);
    SmsSender::assertNothingSent();
});

it('requires email if email template has value', function () {
    Mail::fake();
    SmsSender::fake();
    Event::fake([TriggeredService::class, Invited::class]);

    $application = Application::factory()->guest()->create();

    $service = new InviteApplicantService([
        'data' => [
            'application' => $application->guid,
            'email-template' => 'tenant-default',
            'email' => null,
        ],
    ], false);

    try {
        $service->run();
        $this->fail('Expected InviteApplicantException');
    } catch (InviteApplicantException $e) {
        expect($e->validator->errors()->keys())->toContain('email');
    }

    Event::assertNotDispatched(TriggeredService::class);
    Event::assertNotDispatched(Invited::class);

    Mail::assertNotSent(SendMail::class);
    SmsSender::assertNothingSent();
});

it('set the invitee as owner of application', function () {
    Mail::fake();
    SmsSender::fake();

    config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->guest()->create();

    $service = new InviteApplicantService([
        'data' => [
            'application' => $application->guid,
            'email' => 'joy.tapar@nodifi.test',
            'first-name' => 'Joy',
            'last-name' => 'Tapar',
            'email-template' => 'tenant-default',
            'redirect-url' => 'https://nodifi.nodificloud.test/some/path',
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);

    // Refresh the application to get the owner
    $application = Application::firstWhere('guid', $application->guid);

    Mail::assertSent(SendMail::class, function (SendMail $mail) use ($application) {
        return $mail->hasTo('joy.tapar@nodifi.test')
            && Str::startsWith(data_get($mail, 'data.body.url'), "https://nodifi.nodificloud.test/some/path?app={$application->guid}&token=");
    });

    expect($application->owner()->where('email', 'joy.tapar@nodifi.test')->exists())->toBeTrue();

    SmsSender::assertNothingSent();
});

it('disallows invitee as application owner in owned application', function () {
    $this->setSnowflakeWorkerId(31);

    $this->travelTo('2023-11-24 16:07:00');

    Mail::fake();
    SmsSender::fake();

    config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->guest()->create();

    // Create an existing user and set them as the application owner directly
    /** @var \App\User $user */
    $user = User::factory()->active()->create([
        'email' => 'dev.pgatest@nodifi.test',
    ]);

    // set the owner of the application
    $application->owner()->associate($user)->save();

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);
    Service::$request->setUserResolver(fn () => $admin);

    $service = new InviteApplicantService([
        'data' => [
            'application' => $application->guid,
            'email' => 'joy.tapar@nodifi.test',
            'first-name' => 'Joy',
            'last-name' => 'Tapar',
            'email-template' => 'tenant-default',
            'redirect-url' => 'https://nodifi.nodificloud.test/some/path',
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);

    // Refresh the application to get the owner
    $application = Application::firstWhere('guid', $application->guid);

    Mail::assertSent(SendMail::class, function (SendMail $mail) use ($application) {
        return $mail->hasTo('joy.tapar@nodifi.test')
            && Str::startsWith(data_get($mail, 'data.body.url'), "https://nodifi.nodificloud.test/some/path?app={$application->guid}&token=");
    });

    expect($application->owner()->where('email', $user->email)->exists())->toBeTrue();

    SmsSender::assertNothingSent();
});

it('sends an sms to invite an applicant', function () {
    SmsSender::fake();
    Mail::fake();
    Event::fake([TriggeredService::class, Invited::class]);

    config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

    $application = Application::factory()->guest()->create();

    $service = new InviteApplicantService([
        'data' => [
            'application' => $application->guid,
            'email' => 'joy.tapar@nodifi.test',
            'sms-template' => 'tenant-default',
            'mobile-phone' => '0484371494',
            'redirect-url' => 'https://nodifi.nodificloud.test/some/path',
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);

    Event::assertNotDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.invite'
    );

    Event::assertDispatched(Invited::class, function (Invited $e) use ($application) {
        return $e->application->is($application)
            && $e->user->is(User::firstWhere('email', 'joy.tapar@nodifi.test'));
    });

    SmsSender::assertSent([
        'mobile_number' => '0484371494',
    ]);

    Mail::assertNotSent(SendMail::class);
});

it('does not send sms without redirect url', function () {
    SmsSender::fake();
    Mail::fake();
    Event::fake([TriggeredService::class, Invited::class]);

    $application = Application::factory()->guest()->create();

    $service = new InviteApplicantService([
        'data' => [
            'application' => $application->guid,
            'email' => 'joy.tapar@nodifi.test',
            'sms-template' => 'tenant-default',
            'mobile-phone' => '0484371494',
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);

    Event::assertNotDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.invite'
    );

    Event::assertDispatched(Invited::class, function (Invited $e) use ($application) {
        return $e->application->is($application)
            && $e->user->is(User::firstWhere('email', 'joy.tapar@nodifi.test'));
    });

    SmsSender::assertNothingSent();

    Mail::assertNotSent(SendMail::class);
});

it('disallows sending sms without mobile phone', function () {
    SmsSender::fake();
    Mail::fake();
    Event::fake([TriggeredService::class, Invited::class]);

    $application = Application::factory()->guest()->create();

    $service = new InviteApplicantService([
        'data' => [
            'application' => $application->guid,
            'email' => 'joy.tapar@nodifi.test',
            'sms-template' => 'tenant-default',
        ],
    ], false);

    try {
        $service->run();
        $this->fail('Expected InviteApplicantException');
    } catch (InviteApplicantException $e) {
        expect($e->validator->errors()->keys())->toContain('mobile-phone');
    }

    Event::assertNotDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.invite'
    );

    Event::assertNotDispatched(Invited::class);

    SmsSender::assertNothingSent();
    Mail::assertNotSent(SendMail::class);
});

it('allows a valid body url to send sms', function () {
    Mail::fake();
    SmsSender::fake();

    config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->guest()->create();

    $service = new InviteApplicantService([
        'data' => [
            'application' => $application->guid,
            'email' => 'joy.tapar@nodifi.test',
            'sms-template' => 'tenant-default',
            'mobile-phone' => '0484371494',
            'redirect-url' => 'https://nodifi.nodificloud.test/some/path',
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);

    SmsSender::assertSent(function ($sms) use ($application) {
        return $sms['mobile_number'] == '0484371494'
        && Str::contains($sms['sms_text'], "https://nodifi.nodificloud.test/some/path?app={$application->guid}&token=");
    });
    Mail::assertNotSent(SendMail::class);
});

it('disallows a poisoning of redirect url when sending an sms', function () {
    Mail::fake();
    SmsSender::fake();

    config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->guest()->create();

    $service = new InviteApplicantService([
        'data' => [
            'application' => $application->guid,
            'email' => 'joy.tapar@nodifi.test',
            'sms-template' => 'tenant-default',
            'mobile-phone' => '0484371494',
            'redirect-url' => 'https://another-tenant.dummy.test/some/path',
        ],
    ], false);

    try {
        $service->run();
        $this->fail('Expected InviteApplicantException');
    } catch (InviteApplicantException $e) {
        expect($e->validator->errors()->keys())->toContain('redirect-url');
    }

    SmsSender::assertNothingSent();
    Mail::assertNotSent(SendMail::class);
});

it('can invite an applicant with the current sub domain as redirect-url', function () {
    Mail::fake();
    SmsSender::fake();

    config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->guest()->create();

    $service = new InviteApplicantService([
        'data' => [
            'application' => $application->guid,
            'email' => 'joy.tapar@nodifi.test',
            'sms-template' => 'tenant-default',
            'mobile-phone' => '0484371494',
            'redirect-url' => 'https://nodifi.nodificloud.test/some/path',
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);

    SmsSender::assertSent(function ($sms) use ($application) {
        return $sms['mobile_number'] == '0484371494'
        && Str::contains($sms['sms_text'], "https://nodifi.nodificloud.test/some/path?app={$application->guid}&token=");
    });
    Mail::assertNotSent(SendMail::class);
});
