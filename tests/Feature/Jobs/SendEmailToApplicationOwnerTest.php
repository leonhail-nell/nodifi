<?php

declare(strict_types=1);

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

uses(TenantedTestCase::class);

it('will send notification to app owner if target is null', function () {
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
});

it('will send notification to sf app owner and app owner if target is assister', function () {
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

    $application->owner->update([
        'email' => 'cherry.on.top@test.com',
    ]);

    SendEmailToApplicationOwner::dispatch($application, $application->flowStatuses->first()->flow, Auth::user());

    $applicantName = $application->getPrimaryPerson()->name();
    $authUser = Auth::user();

    Mail::assertSent(SendMail::class, function (SendMail $mail) use ($application, $applicantName, $authUser) {
        return $mail->hasTo(['cherry.on.top@test.com', 'Oppowner@pgatest.com'])
        && $mail->data->body['tenant'] === 'Nodifi Testing Tenant'
        && $mail->data->body['name'] === $applicantName
            && $mail->data->body['username'] === $authUser->username
            && $mail->data->body['owner'] === $application->owner->name
            && Str::endsWith($mail->data->body['url'], $application->guid);
    });

    Mail::assertSent(SendMail::class);
});

it('will send an email if application has tick n flick', function () {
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
});

it('will not send an email if application has no tag invite', function () {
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
});

it('will not send an email if lead has no opportunity', function () {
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
});

it('will not send an email if lead has opportunity', function () {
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
});
