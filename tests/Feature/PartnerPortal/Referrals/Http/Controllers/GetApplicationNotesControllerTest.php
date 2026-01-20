<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Note;
use App\Models\Application\ReferralHub;
use App\PartnerPortal\Referrals\Http\Controllers\GetApplicationNotesController;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('PartnerPortals');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->referralHub = ReferralHub::factory()
        ->for($this->group = $this->actor->defaultGroup)
        ->create();

    $this->application = Application::factory()
        ->for($this->group)
        ->for($this->referralHub, 'referredTo')
        ->for($this->actor, 'referredBy')
        ->for($this->referralHubOwner = $this->group->referralAgreementExecutors()->first(), 'owner')
        ->create();

    $this->notes = Note::factory()
        ->count(3)
        ->sequence(
            ['created_at' => Date::now()->subDays(2)],
            ['created_at' => Date::now()->subDays(1)],
            ['created_at' => Date::now()],
        )
        ->forApplication($this->application)
        ->for($this->actor, 'createdBy')
        ->create();
});

describe(GetApplicationNotesController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(
            uri: route('api.v2.partner-portal.referrals.notes', ['application' => $this->application->guid]))
            ->assertUnauthorized();
    });

    it('returns paginated notes for an application', function () {
        getJson(
            uri: route('api.v2.partner-portal.referrals.notes', ['application' => $this->application->guid]),
            headers: $this->authenticateAs($this->actor)
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect(Arr::get($response->json(), 'data'))
                ->toHaveCount(3)
                ->{0}->id->toBe($this->notes[2]->id)
                ->{0}->message->toBe($this->notes[2]->content)
                ->{0}->subject->toBe($this->notes[2]->subject)
                ->{0}->createdBy->toBe($this->actor->name)
                ->{0}->createdAt->toBe($this->notes[2]->created_at->format('Y-m-d H:i:s'))
                ->{1}->id->toBe($this->notes[1]->id)
                ->{1}->message->toBe($this->notes[1]->content)
                ->{2}->id->toBe($this->notes[0]->id)
                ->{2}->message->toBe($this->notes[0]->content)
            );
    });

    it('returns empty collection when application has no notes', function () {
        $application = Application::factory()
            ->for($this->group)
            ->for($this->referralHub, 'referredTo')
            ->for($this->actor, 'referredBy')
            ->for($this->referralHubOwner, 'owner')
            ->create();

        getJson(
            uri: route('api.v2.partner-portal.referrals.notes', ['application' => $application->guid]),
            headers: $this->authenticateAs($this->actor)
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect(Arr::get($response->json(), 'data'))
                ->toBeEmpty()
            );
    });

    it('paginates the results', function () {
        Note::query()->delete();

        Note::factory()
            ->count(20)
            ->forApplication($this->application)
            ->for($this->actor, 'createdBy')
            ->create();

        getJson(
            uri: route('api.v2.partner-portal.referrals.notes', [
                'application' => $this->application->guid,
                'page' => 2,
                'per_page' => 10,
            ]),
            headers: $this->authenticateAs($this->actor)
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect(Arr::get($response->json(), 'data'))
                ->toHaveCount(10)
                ->and($response->json('meta'))
                ->current_page->toBe(2)
                ->per_page->toBe(10)
                ->total->toBe(20)
            );
    });

    it('allows user to specify custom per_page amount', function () {
        Note::query()->delete();

        Note::factory()
            ->count(20)
            ->forApplication($this->application)
            ->for($this->actor, 'createdBy')
            ->create();

        getJson(
            uri: route('api.v2.partner-portal.referrals.notes', [
                'application' => $this->application->guid,
                'page' => 1,
                'per_page' => 20,
            ]),
            headers: $this->authenticateAs($this->actor)
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect(Arr::get($response->json(), 'data'))
                ->toHaveCount(20)
                ->and($response->json('meta'))
                ->current_page->toBe(1)
                ->per_page->toBe(20)
                ->total->toBe(20)
            );
    });
});
