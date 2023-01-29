<?php

namespace Tests\Feature\Api\Contracts\Services;

use App\Events\Application\Invited;
use App\Events\Services\TriggeredService;
use App\Http\Helpers\JsonApi\Resources;
use App\Mail\SendMail;
use App\Nodifi\Facades\SmsSender;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class InviteToApplicationServiceTest extends TenantedTestCase
{
    /** @test */
    public function it_can_invite_an_applicant_to_an_application_with_schema_assertion()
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
            ->assertJsonSchema('schemas/services/invite-to-application.json');

        $this->assertTrue($application->users()->where('email', 'michael.dyrynda@nodifi.test')->exists());
        $this->assertEquals(++$userCount, Resources::getModel('users')->count());

        Event::assertNotDispatched(
            TriggeredService::class, fn (TriggeredService $event) => $event->eventName === 'run.invite'
        );

        Event::assertDispatched(Invited::class, function (Invited $event) use ($application) {
            return $event->application->is($application)
                && $event->user->is(Resources::getModel('users')->firstWhere('email', 'michael.dyrynda@nodifi.test'));
        });

        Mail::assertSent(SendMail::class);
        SmsSender::assertNothingSent();
    }
}
