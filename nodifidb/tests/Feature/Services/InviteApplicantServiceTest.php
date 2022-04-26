<?php

namespace Tests\Feature\Services;

use App\Events\Application\Invited;
use App\Events\Services\TriggeredService;
use App\Models\Mail\SendMail;
use Event;
use Illuminate\Support\Facades\Mail;
use Resources;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class InviteApplicantServiceTest extends TenantedTestCase
{
    /** @test */
    public function it_can_invite_an_applicant_to_an_application()
    {
        Event::fake([TriggeredService::class, Invited::class]);

        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        $userCount = Resources::getModel('users')->count();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->getKey(),
                    'email' => 'michael.dyrynda@nodifi.test',
                    'first-name' => 'Michael',
                    'last-name' => 'Dyrynda',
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
    }

    /** @test */
    public function it_can_invite_an_applicant_to_an_application_with_no_first_name()
    {
        Event::fake([TriggeredService::class, Invited::class]);

        $application = FactoryHelpers::factory('applications')->create();

        $userCount = Resources::getModel('users')->count();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->getKey(),
                    'email' => 'michael.dyrynda@nodifi.test',
                    'last-name' => 'Dyrynda',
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
    }

    /** @test */
    public function it_can_invite_an_applicant_to_an_application_with_no_last_name()
    {
        Event::fake([TriggeredService::class, Invited::class]);

        $application = FactoryHelpers::factory('applications')->create();

        $userCount = Resources::getModel('users')->count();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->getKey(),
                    'email' => 'michael.dyrynda@nodifi.test',
                    'first-name' => 'Michael',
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
    }

    /** @test */
    public function it_can_invite_an_applicant_to_an_application_with_no_name()
    {
        Event::fake([TriggeredService::class, Invited::class]);

        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        $userCount = Resources::getModel('users')->count();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->getKey(),
                    'email' => 'michael.dyrynda@nodifi.test',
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
    }

    /** @test */
    public function it_does_not_create_a_new_user_for_an_existing_user()
    {
        Event::fake([TriggeredService::class, Invited::class]);

        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        FactoryHelpers::factory('users')->state('active')->create([
            'email' => 'michael.dyrynda@nodifi.test',
        ]);

        $userCount = Resources::getModel('users')->count();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->getKey(),
                    'email' => 'michael.dyrynda@nodifi.test',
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
    }

    /** @test */
    public function it_does_create_a_new_user_for_an_existing_user_that_is_inactive()
    {
        Event::fake([TriggeredService::class, Invited::class]);

        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        FactoryHelpers::factory('users')->state('inactive')->create([
            'email' => 'michael.dyrynda@nodifi.test',
        ]);

        $userCount = Resources::getModel('users')->count();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->getKey(),
                    'email' => 'michael.dyrynda@nodifi.test',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonFragment([
                'email' => 'michael.dyrynda@nodifi.test',
                'application' => $application->getKey(),
            ]);

        $this->assertSame($application->users()->where('email', 'michael.dyrynda@nodifi.test')->exists());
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
    }

    /** @test */
    public function it_requires_an_application_to_send_an_invite()
    {
        Event::fake([TriggeredService::class, Invited::class]);

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'email' => 'michael.dyrynda@nodifi.test',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(400);

        Event::assertNotDispatched(TriggeredService::class);
        Event::assertNotDispatched(Invited::class);
    }

    /** @test */
    public function it_requires_an_email_to_send_an_invite()
    {
        Event::fake([TriggeredService::class, Invited::class]);

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => 'irrelevant',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(400);

        Event::assertNotDispatched(TriggeredService::class);
        Event::assertNotDispatched(Invited::class);
    }

    /** @test */
    public function it_disallows_inviting_an_applicant_to_an_application_the_user_cannot_access()
    {
        Event::fake([TriggeredService::class, Invited::class]);

        $application = FactoryHelpers::factory('applications')->state('owned')->create();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->getKey(),
                    'email' => 'michael.dyrynda@nodifi.test',
                ],
            ], $this->authenticateAs($this->resolveActor('user')))
            ->assertForbidden();

        Event::assertNotDispatched(TriggeredService::class);
        Event::assertNotDispatched(Invited::class);

        $this->assertTrue($application->users()->where('email', 'michael.dyrynda@nodifi.test')->doesntExist());
    }

    /** @test */
    public function it_requires_a_valid_application()
    {
        Event::fake([TriggeredService::class, Invited::class]);

        $application = FactoryHelpers::factory('applications')->state('owned')->create();

        $this
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => 'willnotexist',
                    'email' => 'michael.dyrynda@nodifi.test',
                ],
            ], $this->authenticateAs($this->resolveActor('user')))
            ->assertStatus(400);

        Event::assertNotDispatched(TriggeredService::class);
        Event::assertNotDispatched(Invited::class);

        $this->assertTrue($application->users()->where('email', 'michael.dyrynda@nodifi.test')->doesntExist());
    }

    /** @test */
    public function it_sends_the_applicant_invitation_email()
    {
        Mail::fake();

        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        $this
            ->withoutExceptionHandling()
            ->postJson(route('run-service', 'invite'), [
                'data' => [
                    'application' => $application->getKey(),
                    'email' => 'michael.dyrynda@nodifi.test',
                    'first-name' => 'Michael',
                    'last-name' => 'Dyrynda',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonFragment([
                'email' => 'michael.dyrynda@nodifi.test',
                'application' => $application->getKey(),
            ]);

        Mail::assertSent(
            SendMail::class,
            fn (SendMail $mail) => $mail->hasTo('michael.dyrynda@nodifi.test')
        );

        $this->assertTrue($application->users()->where('email', 'michael.dyrynda@nodifi.test')->exists());
    }
}
