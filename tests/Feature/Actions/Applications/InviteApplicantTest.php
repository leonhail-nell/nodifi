<?php

declare(strict_types=1);

use App\Actions\Applications\InviteApplicant;
use App\Events\Application\Invited;
use App\Events\Services\TriggeredService;
use App\Mail\SendMail;
use App\Models\Application\Application;
use App\Nodifi\Facades\SmsSender;
use App\User;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Tests\TenantedTestCase;

/**
 * @group Applications
 */
class InviteApplicantTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_invites_an_applicant(): void
    {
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
                ->assertSeeInHtml('Please click the button below to get started. The link will expire in 48 hours.')
                ->assertSeeInHtml($application->guid);

        });

        SmsSender::assertNothingSent();
    }
}
