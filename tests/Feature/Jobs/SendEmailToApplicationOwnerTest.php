<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Jobs\SendEmailToApplicationOwner;
use App\Mail\SendMail;
use App\Models\Application\Application;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('will send notification to app owner if target is null', function () {
    Mail::fake();

    Passport::actingAs(User::factory()->active()->create([
        'username' => 'test.user',
    ]));

    $application = Application::factory()
        ->consumerIndividual()
        ->withFlowStatusesInviteFlowTag()
        ->withSetOpportunityIdActiveAssisterSubmissions()
        ->owned()
        ->create([
            'guid' => '76f9a0a6-9b5c-4a5a-ac46-720d68cae3f5',
        ]);

    $application->owner->update([
        'first_name' => 'Joy',
        'last_name' => 'Tapar',
        'email' => 'joy.tapar@test.com',
    ]);

    $application->users()->attach($application->owner);

    SendEmailToApplicationOwner::dispatch($application, $application->flowStatuses->first()->flow, Auth::user());

    $this->assertNull($application->target);

    Mail::assertSent(SendMail::class, function (SendMail $mail) {
        expect($mail)
            ->hasTo('joy.tapar@test.com')->toBeTrue()
            ->data->body->toMatchArray([
                'tenant' => 'Nodifi',
                'name' => 'Jane Smith',
                'username' => 'test.user',
                'owner' => 'Joy Tapar',
            ])
            ->data->body->{'url'}->toContain('76f9a0a6-9b5c-4a5a-ac46-720d68cae3f5');

        return true;
    });
});

it('will send notification to sf app owner and app owner if target is assister', function () {
    Mail::fake();

    Passport::actingAs(User::factory()->active()->create([
        'username' => 'test.user',
    ]));

    $application = Application::factory()
        ->consumerIndividual()
        ->targetAssister()
        ->owned()
        ->withFlowStatusesInviteFlowTag()
        ->withSetOpportunityIdActiveAssisterSubmissions()
        ->create([
            'guid' => 'cb2a9ec8-d875-4026-8b23-f31049191672',
        ]);

    $application->owner->update([
        'first_name' => 'Cherry',
        'last_name' => "O'Top",
        'email' => 'cherry.on.top@test.com',
    ]);

    SendEmailToApplicationOwner::dispatch($application, $application->flowStatuses->first()->flow, Auth::user());

    Mail::assertSent(SendMail::class, function (SendMail $mail) {
        expect($mail)
            ->hasTo(['cherry.on.top@test.com', 'Oppowner@pgatest.com'])->toBeTrue()
            ->data->body->toMatchArray([
                'tenant' => 'Nodifi',
                'name' => 'Jane Smith',
                'username' => 'test.user',
                'owner' => "Cherry O'Top",
            ])
            ->data->body->url->toContain('cb2a9ec8-d875-4026-8b23-f31049191672');

        return true;
    });

    Mail::assertSent(SendMail::class);
});

it('will send an email if application has tick n flick', function () {
    Mail::fake();

    Passport::actingAs(User::factory()->active()->create([
        'username' => 'test.user',
    ]));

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

    Passport::actingAs(User::factory()->active()->create([
        'username' => 'test.user',
    ]));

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

    Passport::actingAs(User::factory()->active()->create([
        'username' => 'test.user',
    ]));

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

    Passport::actingAs(User::factory()->active()->create([
        'username' => 'test.user',
    ]));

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
