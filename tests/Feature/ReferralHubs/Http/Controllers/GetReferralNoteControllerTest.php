<?php

declare(strict_types=1);

use App\Enums\ClientApi\Scope;
use App\Models\Application\Application;
use App\ReferralHubs\Http\Controllers\GetReferralNoteController;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetReferralNoteController::class, function () {
    it('authenticates the endpoint', function () {
        $application = Application::factory()->create();

        $note = $application->brokerNotes()->create([
            'created_by_id' => $this->resolveActor('user')->id,
            'content' => 'Another really important note',
            'public' => true,
        ]);

        getJson(route('client.referrals.notes.show', [
            'referral' => Application::factory()->create()->guid,
            'brokerNote' => $note->id,
        ]))->assertUnauthorized();
    });

    it('rejects a guest user with the correct scope set', function () {
        $application = Application::factory()->create();

        $note = $application->brokerNotes()->create([
            'created_by_id' => $this->resolveActor('user')->id,
            'content' => 'Another really important note',
            'public' => true,
        ]);

        getJson(route('client.referrals.notes.show', [
            'referral' => Application::factory()->create()->guid,
            'brokerNote' => $note->id,
        ]), $this->authenticateAsGuest(null, Scope::SubmitReferral))->assertUnauthorized();
    });

    it('rejects an authenticated user personal access token without the correct scope', function () {
        $user = $this->resolveActor('user');

        $application = Application::factory()->create();

        $note = $application->brokerNotes()->create([
            'created_by_id' => $user->id,
            'content' => 'Another really important note',
            'public' => true,
        ]);

        getJson(route('client.referrals.notes.show', [
            'referral' => $application->guid,
            'brokerNote' => $note->id,
        ]), $this->authenticateAsPat($user))->assertForbidden();
    });

    it('rejects an authenticated user with the correct scope if not referrer/owner of application', function () {
        $user = $this->resolveActor('user');

        $application = Application::factory()->create();

        $note = $application->brokerNotes()->create([
            'created_by_id' => $user->id,
            'content' => 'Another really important note',
            'public' => true,
        ]);

        getJson(route('client.referrals.notes.show', [
            'referral' => Application::factory()->create()->guid,
            'brokerNote' => $note->id,
        ]), $this->authenticateAsPat($user, scopes: Scope::SubmitReferral))->assertForbidden();
    });

    it('allows an authenticated user with the correct scope to view an individual note', function () {
        Date::setTestNow('2025-01-01 00:00:00');

        $user = $this->resolveActor('user');

        $application = Application::factory()->approved()->create([
            'guid' => '21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98',
            'referred_by_id' => $user->id,
        ]);

        $application->brokerNotes()->createMany([
            [
                'id' => '1',
                'created_by_id' => $user->id,
                'content' => 'A really important note',
                'public' => true,
            ],
            [
                'id' => '2',
                'created_by_id' => $user->id,
                'content' => 'Another really important note',
                'public' => true,
            ],
        ]);

        getJson(
            uri: route('client.referrals.notes.show', [
                'referral' => $application->guid,
                'brokerNote' => '2',
            ]),
            headers: [...$this->authenticateAsPat($user, scopes: Scope::SubmitReferral)]
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', fn (AssertableJson $json) => $json
                    ->where('id', '2')
                    ->where('application_id', '21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98')
                    ->where('created_by', 'testing.user')
                    ->where('created_by_email', 'testing.user@nodifi.com.au')
                    ->where('created_at', '2025-01-01T00:00:00+00:00')
                    ->where('content', 'Another really important note'))
            );
    });

    it('will 403 if a private note', function () {
        Date::setTestNow('2025-01-01 00:00:00');

        $user = $this->resolveActor('user');

        $application = Application::factory()->approved()->create([
            'guid' => '21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98',
            'referred_by_id' => $user->id,
        ]);

        $application->brokerNotes()->createMany([
            [
                'id' => '1',
                'created_by_id' => $user->id,
                'content' => 'A really important note',
                'public' => false,
            ],
        ]);

        getJson(
            uri: route('client.referrals.notes.show', [
                'referral' => $application->guid,
                'brokerNote' => '1',
            ]),
            headers: [...$this->authenticateAsPat($user, scopes: Scope::SubmitReferral)]
        )->assertForbidden();
    });
});
