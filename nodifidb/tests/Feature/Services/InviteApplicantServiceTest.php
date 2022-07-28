<?php

namespace Tests\Feature\Services;

use App\Events\Application\Invited;
use App\Events\Services\TriggeredService;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Mail\SendMail;
use App\Nodifi\Facades\SmsSender;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group Services
 */
class InviteApplicantServiceTest extends TenantedTestCase
{
    /** @test */
    public function it_can_invite_an_applicant_to_an_application()
    {
        Mail::fake();
        SmsSender::fake();
        Event::fake([TriggeredService::class, Invited::class]);

        config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        $userCount = Resources::getModel('users')->count();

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
            ->assertJsonFragment([
                'email' => 'michael.dyrynda@nodifi.test',
                'application' => $application->getKey(),
            ]);

        $this->assertTrue($application->users()->where('email', 'michael.dyrynda@nodifi.test')->exists());
        $this->assertEquals(++$userCount, Resources::getModel('users')->count());

        Event::assertNotDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.invite'
        );

        Event::assertDispatched(Invited::class, function (Invited $e) use ($application) {
            return $e->application->is($application)
                && $e->user->is(Resources::getModel('users')->firstWhere('email', 'michael.dyrynda@nodifi.test'));
        });

        Mail::assertSent(SendMail::class);
        SmsSender::assertNothingSent();
    }

    /** @test */
    public function it_can_invite_an_applicant_to_an_application_with_no_first_name()
    {
        Mail::fake();
        SmsSender::fake();
        Event::fake([TriggeredService::class, Invited::class]);

        $application = FactoryHelpers::factory('applications')->create();

        $userCount = Resources::getModel('users')->count();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->guid,
                    'email' => 'michael.dyrynda@nodifi.test',
                    'last-name' => 'Dyrynda',
                    'email-template' => 'tenant-default',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonFragment([
                'email' => 'michael.dyrynda@nodifi.test',
                'application' => $application->getKey(),
            ]);

        $this->assertTrue($application->users()->where('email', 'michael.dyrynda@nodifi.test')->exists());
        $this->assertEquals(++$userCount, Resources::getModel('users')->count());

        Event::assertNotDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.invite'
        );

        Event::assertDispatched(Invited::class, function (Invited $e) use ($application) {
            return $e->application->is($application)
                && $e->user->is(Resources::getModel('users')->firstWhere('email', 'michael.dyrynda@nodifi.test'));
        });

        Mail::assertSent(SendMail::class);
        SmsSender::assertNothingSent();
    }

    /** @test */
    public function it_can_invite_an_applicant_to_an_application_with_no_last_name()
    {
        Mail::fake();
        SmsSender::fake();
        Event::fake([TriggeredService::class, Invited::class]);

        $application = FactoryHelpers::factory('applications')->create();

        $userCount = Resources::getModel('users')->count();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->guid,
                    'email' => 'michael.dyrynda@nodifi.test',
                    'first-name' => 'Michael',
                    'email-template' => 'tenant-default',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonFragment([
                'email' => 'michael.dyrynda@nodifi.test',
                'application' => $application->getKey(),
            ]);

        $this->assertTrue($application->users()->where('email', 'michael.dyrynda@nodifi.test')->exists());
        $this->assertEquals(++$userCount, Resources::getModel('users')->count());

        Event::assertNotDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.invite'
        );

        Event::assertDispatched(Invited::class, function (Invited $e) use ($application) {
            return $e->application->is($application)
                && $e->user->is(Resources::getModel('users')->firstWhere('email', 'michael.dyrynda@nodifi.test'));
        });

        Mail::assertSent(SendMail::class);
        SmsSender::assertNothingSent();
    }

    /** @test */
    public function it_can_invite_an_applicant_to_an_application_with_no_name()
    {
        Mail::fake();
        SmsSender::fake();
        Event::fake([TriggeredService::class, Invited::class]);

        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        $userCount = Resources::getModel('users')->count();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->guid,
                    'email' => 'michael.dyrynda@nodifi.test',
                    'email-template' => 'tenant-default',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonFragment([
                'email' => 'michael.dyrynda@nodifi.test',
                'application' => $application->getKey(),
            ]);

        $this->assertTrue($application->users()->where('email', 'michael.dyrynda@nodifi.test')->exists());
        $this->assertEquals(++$userCount, Resources::getModel('users')->count());

        Event::assertNotDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.invite'
        );

        Event::assertDispatched(Invited::class, function (Invited $e) use ($application) {
            return $e->application->is($application)
                && $e->user->is(Resources::getModel('users')->firstWhere('email', 'michael.dyrynda@nodifi.test'));
        });

        Mail::assertSent(SendMail::class);
        SmsSender::assertNothingSent();
    }

    /** @test */
    public function it_does_not_create_a_new_user_for_an_existing_user()
    {
        Mail::fake();
        SmsSender::fake();
        Event::fake([TriggeredService::class, Invited::class]);

        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        FactoryHelpers::factory('users')->state('active')->create([
            'email' => 'michael.dyrynda@nodifi.test',
        ]);

        $userCount = Resources::getModel('users')->count();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->guid,
                    'email' => 'michael.dyrynda@nodifi.test',
                    'email-template' => 'tenant-default',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonFragment([
                'email' => 'michael.dyrynda@nodifi.test',
                'application' => $application->getKey(),
            ]);

        $this->assertTrue($application->users()->where('email', 'michael.dyrynda@nodifi.test')->exists());
        $this->assertEquals($userCount, Resources::getModel('users')->count());

        Event::assertNotDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.invite'
        );

        Event::assertDispatched(Invited::class, function (Invited $e) use ($application) {
            return $e->application->is($application)
                && $e->user->is(Resources::getModel('users')->firstWhere('email', 'michael.dyrynda@nodifi.test'));
        });

        Mail::assertSent(SendMail::class);
        SmsSender::assertNothingSent();
    }

    /** @test */
    public function it_does_create_a_new_user_for_an_existing_user_that_is_inactive()
    {
        Mail::fake();
        SmsSender::fake();
        Event::fake([TriggeredService::class, Invited::class]);

        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        FactoryHelpers::factory('users')->state('inactive')->create([
            'email' => 'michael.dyrynda@nodifi.test',
        ]);

        $userCount = Resources::getModel('users')->count();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->guid,
                    'email' => 'michael.dyrynda@nodifi.test',
                    'email-template' => 'tenant-default',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonFragment([
                'email' => 'michael.dyrynda@nodifi.test',
                'application' => $application->getKey(),
            ]);

        $this->assertTrue($application->users()->where('email', 'michael.dyrynda@nodifi.test')->exists());
        $this->assertEquals(++$userCount, Resources::getModel('users')->count());

        Event::assertNotDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.invite'
        );

        Event::assertDispatched(Invited::class, function (Invited $e) use ($application) {
            return $e->application->is($application)
                && $e->user->is(Resources::getModel('users')->firstWhere([
                    'email' => 'michael.dyrynda@nodifi.test',
                    'active' => 1,
                ]));
        });

        Mail::assertSent(SendMail::class);
        SmsSender::assertNothingSent();
    }

    /** @test */
    public function it_requires_an_application_to_send_an_invite()
    {
        Mail::fake();
        SmsSender::fake();
        Event::fake([TriggeredService::class, Invited::class]);

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'email' => 'michael.dyrynda@nodifi.test',
                    'email-template' => 'tenant-default',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJson([
                'fields' => ['application'],
            ])
            ->assertStatus(400);

        Event::assertNotDispatched(TriggeredService::class);
        Event::assertNotDispatched(Invited::class);

        Mail::assertNotSent(SendMail::class);
        SmsSender::assertNothingSent();
    }

    /** @test */
    public function it_requires_an_email_to_send_an_invite()
    {
        Mail::fake();
        SmsSender::fake();
        Event::fake([TriggeredService::class, Invited::class]);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->guid,
                    'email' => 'michael.dyrynda@nodifi.com.au',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJson([
                'fields' => ['email-template'],
            ])
            ->assertStatus(400);

        Event::assertNotDispatched(TriggeredService::class);
        Event::assertNotDispatched(Invited::class);

        Mail::assertNotSent(SendMail::class);
        SmsSender::assertNothingSent();
    }

    /** @test */
    public function it_disallows_inviting_an_applicant_to_an_application_the_user_cannot_access()
    {
        Mail::fake();
        SmsSender::fake();
        Event::fake([TriggeredService::class, Invited::class]);

        $application = FactoryHelpers::factory('applications')->state('owned')->create();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->guid,
                    'email' => 'michael.dyrynda@nodifi.test',
                    'email-template' => 'tenant-default',
                ],
            ], $this->authenticateAs($this->resolveActor('user')))
            ->assertForbidden();

        Event::assertNotDispatched(TriggeredService::class);
        Event::assertNotDispatched(Invited::class);

        $this->assertTrue($application->users()->where('email', 'michael.dyrynda@nodifi.test')->doesntExist());

        Mail::assertNotSent(SendMail::class);
        SmsSender::assertNothingSent();
    }

    /** @test */
    public function it_requires_a_valid_application()
    {
        Mail::fake();
        SmsSender::fake();
        Event::fake([TriggeredService::class, Invited::class]);

        $application = FactoryHelpers::factory('applications')->state('owned')->create();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => 'willnotexist',
                    'email' => 'michael.dyrynda@nodifi.test',
                    'email-template' => 'tenant-default',
                ],
            ], $this->authenticateAs($this->resolveActor('user')))
            ->assertJson([
                'fields' => ['application'],
            ])
            ->assertStatus(400);

        Event::assertNotDispatched(TriggeredService::class);
        Event::assertNotDispatched(Invited::class);

        $this->assertTrue($application->users()->where('email', 'michael.dyrynda@nodifi.test')->doesntExist());

        Mail::assertNotSent(SendMail::class);
        SmsSender::assertNothingSent();
    }

    /** @test */
    public function it_sends_the_applicant_invitation_email()
    {
        Mail::fake();
        SmsSender::fake();

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->guid,
                    'email' => 'michael.dyrynda@nodifi.test',
                    'first-name' => 'Michael',
                    'last-name' => 'Dyrynda',
                    'email-template' => 'tenant-default',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonFragment([
                'email' => 'michael.dyrynda@nodifi.test',
                'application' => $application->getKey(),
            ]);

        Mail::assertSent(SendMail::class, function (SendMail $mail) {
            return $mail->hasTo('michael.dyrynda@nodifi.test')
                && is_null(data_get($mail, 'data.body.url'));
        });

        $this->assertTrue($application->users()->where('email', 'michael.dyrynda@nodifi.test')->exists());

        SmsSender::assertNothingSent();
    }

    /** @test */
    public function it_disallows_poisoning_of_the_redirect_url()
    {
        Mail::fake();
        SmsSender::fake();

        config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->guid,
                    'email' => 'michael.dyrynda@nodifi.test',
                    'first-name' => 'Michael',
                    'last-name' => 'Dyrynda',
                    'email-template' => 'tenant-default',
                    'redirect-url' => 'https://another-tenant.nodifi.test',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJson([
                'fields' => ['redirect-url'],
            ])
            ->assertStatus(400);

        Mail::assertNotSent(SendMail::class, fn (SendMail $mail) => $mail->hasTo('michael.dyrynda@nodifi.test'));

        $this->assertTrue($application->users()->where('email', 'michael.dyrynda@nodifi.test')->doesntExist());

        SmsSender::assertNothingSent();
    }

    /** @test */
    public function it_allows_a_valid_redirect_url()
    {
        Mail::fake();
        SmsSender::fake();

        config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->guid,
                    'email' => 'michael.dyrynda@nodifi.test',
                    'first-name' => 'Michael',
                    'last-name' => 'Dyrynda',
                    'email-template' => 'tenant-default',
                    'redirect-url' => 'https://nodifi.nodificloud.test/some/path',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        Mail::assertSent(SendMail::class, function (SendMail $mail) use ($application) {
            return $mail->hasTo('michael.dyrynda@nodifi.test')
                && Str::startsWith(data_get($mail, 'data.body.url'), "https://nodifi.nodificloud.test/some/path?app={$application->guid}&token=");
        });

        $this->assertTrue($application->users()->where('email', 'michael.dyrynda@nodifi.test')->exists());

        SmsSender::assertNothingSent();
    }

    /** @test */
    public function it_requires_sms_or_email_template_defined()
    {
        Mail::fake();
        SmsSender::fake();
        Event::fake([TriggeredService::class, Invited::class]);

        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->guid,
                    'email' => 'joy.tapar@nodifi.test',
                ],
            ], $this->authenticateAsGuest())
            ->assertJson([
                'fields' => ['email-template', 'sms-template'],
            ])
            ->assertStatus(400);

        Event::assertNotDispatched(TriggeredService::class);
        Event::assertNotDispatched(Invited::class);

        Mail::assertNotSent(SendMail::class);
        SmsSender::assertNothingSent();
    }

    /** @test */
    public function it_requires_mobile_phone_if_sms_template_has_value()
    {
        Mail::fake();
        SmsSender::fake();
        Event::fake([TriggeredService::class, Invited::class]);

        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->guid,
                    'email' => 'michael.dyrynda@nodifi.test',
                    'sms-template' => 'tenant-default',
                    'mobile-phone' => null,
                ],
            ], $this->authenticateAsGuest())
            ->assertJson([
                'fields' => ['mobile-phone'],
            ])
            ->assertStatus(400);

        Event::assertNotDispatched(TriggeredService::class);
        Event::assertNotDispatched(Invited::class);

        Mail::assertNotSent(SendMail::class);
        SmsSender::assertNothingSent();
    }

    /** @test */
    public function it_requires_email_if_email_template_has_value()
    {
        Mail::fake();
        SmsSender::fake();
        Event::fake([TriggeredService::class, Invited::class]);

        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->guid,
                    'email-template' => 'tenant-default',
                    'email' => null,
                ],
            ], $this->authenticateAsGuest())
            ->assertJson([
                'fields' => ['email'],
            ])
            ->assertStatus(400);

        Event::assertNotDispatched(TriggeredService::class);
        Event::assertNotDispatched(Invited::class);

        Mail::assertNotSent(SendMail::class);
        SmsSender::assertNothingSent();
    }

    /** @test */
    public function it_set_the_invitee_as_owner_of_application()
    {
        Mail::fake();
        SmsSender::fake();

        config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->guid,
                    'email' => 'joy.tapar@nodifi.test',
                    'first-name' => 'Joy',
                    'last-name' => 'Tapar',
                    'email-template' => 'tenant-default',
                    'redirect-url' => 'https://nodifi.nodificloud.test/some/path',
                ],
            ], $this->authenticateAsGuest())
            ->assertOk();

        //Refresh the application to get the owner
        $application = Resources::getModel('applications')->where('guid', $application->guid)->first();

        Mail::assertSent(SendMail::class, function (SendMail $mail) use ($application) {
            return $mail->hasTo('joy.tapar@nodifi.test')
                && Str::startsWith(data_get($mail, 'data.body.url'), "https://nodifi.nodificloud.test/some/path?app={$application->guid}&token=");
        });

        $this->assertTrue($application->owner()->where('email', 'joy.tapar@nodifi.test')->exists());

        SmsSender::assertNothingSent();
    }

    /** @test */
    public function it_disallows_invitee_as_application_owner_in_owned_application()
    {
        Mail::fake();
        SmsSender::fake();

        config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('guest')->create();
        $next = Resources::getModel('users')->nextId();
        $username = "dev.pgatest.{$next}";

        $this
            ->post(route('run-service', 'register-user'), [
                'data' => [
                    'first-name' => 'Dev',
                    'last-name' => 'Pgatest',
                    'email' => 'dev.pgatest@nodifi.test',
                    'password' => 'Secret123!',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertCreated()
            ->assertJsonStructure([
                'message',
                'data' => [
                    'user-id',
                    'user-username',
                ],
            ])
            ->assertJsonMissing(['password']);

        /** @var \App\User $user */
        $user = Resources::getModel('users')
            ->with('groups', 'roles', 'userSetting')
            ->firstWhere('username', $username);

        //set the owner of the application
        $application->owner()->associate($user)->save();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->guid,
                    'email' => 'joy.tapar@nodifi.test',
                    'first-name' => 'Joy',
                    'last-name' => 'Tapar',
                    'email-template' => 'tenant-default',
                    'redirect-url' => 'https://nodifi.nodificloud.test/some/path',
                ],
            ], $this->authenticateAsGuest())
            ->assertOk();

        //Refresh the application to get the owner
        $application = Resources::getModel('applications')->where('guid', $application->guid)->first();

        Mail::assertSent(SendMail::class, function (SendMail $mail) use ($application) {
            return $mail->hasTo('joy.tapar@nodifi.test')
                && Str::startsWith(data_get($mail, 'data.body.url'), "https://nodifi.nodificloud.test/some/path?app={$application->guid}&token=");
        });

        $this->assertTrue($application->owner()->where('email', $user->email)->exists());

        SmsSender::assertNothingSent();
    }

    /** @test */
    public function it_sends_an_sms_to_invite_an_applicant()
    {
        SmsSender::fake();
        Mail::fake();
        Event::fake([TriggeredService::class, Invited::class]);

        config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->guid,
                    'email' => 'joy.tapar@nodifi.test',
                    'sms-template' => 'tenant-default',
                    'mobile-phone' => '0484371494',
                    'redirect-url' => 'https://nodifi.nodificloud.test/some/path',
                ],
            ], $this->authenticateAsGuest())
            ->assertStatus(200);

        Event::assertNotDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.invite'
        );

        Event::assertDispatched(Invited::class, function (Invited $e) use ($application) {
            return $e->application->is($application)
                && $e->user->is(Resources::getModel('users')->firstWhere('email', 'joy.tapar@nodifi.test'));
        });

        SmsSender::assertSent([
            'mobile_number' => '0484371494',
        ]);

        Mail::assertNotSent(SendMail::class);
    }

    /** @test */
    public function it_does_not_send_sms_without_redirect_url()
    {
        SmsSender::fake();
        Mail::fake();
        Event::fake([TriggeredService::class, Invited::class]);

        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->guid,
                    'email' => 'joy.tapar@nodifi.test',
                    'sms-template' => 'tenant-default',
                    'mobile-phone' => '0484371494',
                ],
            ], $this->authenticateAsGuest())
            ->assertStatus(200);

        Event::assertNotDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.invite'
        );

        Event::assertDispatched(Invited::class, function (Invited $e) use ($application) {
            return $e->application->is($application)
                && $e->user->is(Resources::getModel('users')->firstWhere('email', 'joy.tapar@nodifi.test'));
        });

        SmsSender::assertNothingSent();

        Mail::assertNotSent(SendMail::class);
    }

    /** @test */
    public function it_disallows_sending_sms_without_mobile_phone()
    {
        SmsSender::fake();
        Mail::fake();
        Event::fake([TriggeredService::class, Invited::class]);

        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->guid,
                    'email' => 'joy.tapar@nodifi.test',
                    'sms-template' => 'tenant-default',
                ],
            ], $this->authenticateAsGuest())
            ->assertJson([
                'fields' => ['mobile-phone'],
            ])
            ->assertStatus(400);

        Event::assertNotDispatched(
            TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.invite'
        );

        Event::assertNotDispatched(Invited::class);

        SmsSender::assertNothingSent();
        Mail::assertNotSent(SendMail::class);
    }

    /** @test */
    public function it_allows_a_valid_body_url_to_send_sms()
    {
        Mail::fake();
        SmsSender::fake();

        config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->guid,
                    'email' => 'joy.tapar@nodifi.test',
                    'sms-template' => 'tenant-default',
                    'mobile-phone' => '0484371494',
                    'redirect-url' => 'https://nodifi.nodificloud.test/some/path',
                ],
            ], $this->authenticateAsGuest())
            ->assertStatus(200);

        SmsSender::assertSent(function ($sms) use ($application) {
            return $sms['mobile_number'] == '0484371494'
            && Str::contains($sms['sms_text'], "https://nodifi.nodificloud.test/some/path?app={$application->guid}&token=");
        });
        Mail::assertNotSent(SendMail::class);
    }

    /** @test */
    public function it_disallows_a_poisoning_of_redirect_url_when_sending_an_sms()
    {
        Mail::fake();
        SmsSender::fake();

        config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->guid,
                    'email' => 'joy.tapar@nodifi.test',
                    'sms-template' => 'tenant-default',
                    'mobile-phone' => '0484371494',
                    'redirect-url' => 'https://another-tenant.nodificloud.test/some/path',
                ],
            ], $this->authenticateAsGuest())
            ->assertJson([
                'fields' => ['redirect-url'],
            ])
            ->assertStatus(400);

        SmsSender::assertNothingSent();
        Mail::assertNotSent(SendMail::class);
    }
}
