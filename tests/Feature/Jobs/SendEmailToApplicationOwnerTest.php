<?php

namespace Tests\Feature\Jobs;

use App\Http\Controllers\SalesforceDataController;
use App\Jobs\SendEmailToApplicationOwner;
use App\Mail\SendMail;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Laravel\Passport\Passport;
use Tests\Fakes\Nodifi\Salesforce\FakeSalesforceController;
use Tests\TenantedTestCase;

class SendEmailToApplicationOwnerTest extends TenantedTestCase
{
    /** @test */
    public function it_will_send_notification_to_app_owner_if_target_is_null()
    {
        Mail::fake();

        Passport::actingAs($this->resolveActor('admin'));

        $application = Application::factory()
            ->consumerIndividual()
            ->withFlowStatusesInviteFlowTag()
            ->withSetOpportunityIdActiveAssisterSubmissions()
            ->owned()
            ->create();

        $application->owner->update([
            'email' => 'joy.tapar@test.com',
        ]);

        $application->users()->attach($application->owner->id);

        SendEmailToApplicationOwner::dispatch($application, $application->flowStatuses->first()->flow, Auth::user());

        $this->assertNull($application->target);

        $applicantName = $application->getPrimaryPerson()->name();
        $authUser = Auth::user();

        Mail::assertSent(SendMail::class, function (SendMail $mail) use ($application, $applicantName, $authUser) {
            return $mail->hasTo('joy.tapar@test.com')
            && $mail->data->body['tenant'] === 'Nodifi Testing Tenant'
            && $mail->data->body['name'] === $applicantName
            && $mail->data->body['username'] === $authUser->username
                && $mail->data->body['owner'] === $application->owner->name
                && Str::endsWith($mail->data->body['url'], $application->guid);
        });
    }

    /** @test */
    public function it_will_send_notification_to_sf_app_owner_if_target_is_assister()
    {
        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        Mail::fake();

        Passport::actingAs($this->resolveActor('admin'));

        $application = Application::factory()
            ->consumerIndividual()
            ->targetAssister()
            ->owned()
            ->withFlowStatusesInviteFlowTag()
            ->withSetOpportunityIdActiveAssisterSubmissions()
            ->create();

        SendEmailToApplicationOwner::dispatch($application, $application->flowStatuses->first()->flow, Auth::user());

        $applicantName = $application->getPrimaryPerson()->name();
        $authUser = Auth::user();

        Mail::assertSent(SendMail::class, function (SendMail $mail) use ($application, $applicantName, $authUser) {
            return $mail->hasTo('Oppowner@pgatest.com')
            && $mail->data->body['tenant'] === 'Nodifi Testing Tenant'
            && $mail->data->body['name'] === $applicantName
                && $mail->data->body['username'] === $authUser->username
                && $mail->data->body['owner'] === $application->owner->name
                && Str::endsWith($mail->data->body['url'], $application->guid);
        });

        Mail::assertSent(SendMail::class);
    }

    /** @test */
    public function it_will_send_an_email_if_application_has_tick_n_flick()
    {
        Mail::fake();

        Passport::actingAs($this->resolveActor('admin'));

        $application = Application::factory()
            ->consumerIndividual()
            ->withFlowStatusesInviteFlowTag()
            ->withSetOpportunityIdActiveAssisterSubmissions()
            ->withTickNFlick()
            ->owned()
            ->create();

        SendEmailToApplicationOwner::dispatch($application, $application->flowStatuses->first()->flow, Auth::user());

        Mail::assertSent(SendMail::class);
    }

    /** @test */
    public function it_will_not_send_an_email_if_application_has_no_tag_invite()
    {
        Mail::fake();

        Passport::actingAs($this->resolveActor('admin'));

        $application = Application::factory()
            ->consumerIndividual()
            ->withFlowStatusesMarketingFlow()
            ->owned()
            ->create();

        SendEmailToApplicationOwner::dispatch($application, $application->flowStatuses->first()->flow, Auth::user());

        $this->assertFalse($application->flowStatuses->first()->flow->hasInviteTag());

        Mail::assertNotSent(SendMail::class);
    }

    /** @test */
    public function it_will_not_send_an_email_if_lead_has_no_opportunity()
    {
        Mail::fake();

        Passport::actingAs($this->resolveActor('admin'));

        $application = Application::factory()
            ->withFlowStatusesInviteFlowTag()
            ->withAssisterSubmissions()
            ->owned()
            ->create();

        $application->assisterSubmissions->first()->update([
            'external_data' => [
                'sf-case' => 'xxxx',
                'sf-frontend-submission' => 'xxxx',
                'sf-application-number' => 'xxxx',
            ],
        ]);

        SendEmailToApplicationOwner::dispatch($application, $application->flowStatuses->first()->flow, Auth::user());

        Mail::assertNotSent(SendMail::class);
    }

    /** @test */
    public function it_will_not_send_an_email_if_lead_has_opportunity()
    {
        Mail::fake();

        Passport::actingAs($this->resolveActor('admin'));

        $application = Application::factory()
            ->consumerIndividual()
            ->withFlowStatusesInviteFlowTag()
            ->withSetOpportunityIdActiveAssisterSubmissions()
            ->owned()
            ->create();

        SendEmailToApplicationOwner::dispatch($application, $application->flowStatuses->first()->flow, Auth::user());

        $this->assertSame('alreadyset', $application->assisterSubmissions->first()->external_data['sf-opportunity']);

        Mail::assertSent(SendMail::class);
    }
}
