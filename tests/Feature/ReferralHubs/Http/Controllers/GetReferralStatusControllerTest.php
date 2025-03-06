<?php

declare(strict_types=1);

use App\Enums\ClientApi\Scope;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\ReferralHubs\Http\Controllers\GetReferralStatusController;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetReferralStatusController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('client.referrals.status', [
            'referral' => Application::factory()->create()->guid,
        ]))
            ->assertUnauthorized();
    });

    it('rejects a guest user with the correct scope set', function () {
        getJson(route('client.referrals.status', [
            'referral' => Application::factory()->create()->guid,
        ]), $this->authenticateAsGuest(null, Scope::SubmitReferral))
            ->assertUnauthorized();
    });

    it('rejects an authenticated user personal access token without the correct scope', function () {
        $user = $this->resolveActor('user');

        getJson(route('client.referrals.status', [
            'referral' => Application::factory()->create([
                'referred_by_id' => $user->id,
            ])->guid,
        ]), $this->authenticateAsPat($user))
            ->assertForbidden();
    });

    it('rejects an authenticated user with the correct scope if not referrer/owner of application', function () {
        $user = $this->resolveActor('user');

        getJson(route('client.referrals.status', [
            'referral' => Application::factory()->create()->guid,
        ]), $this->authenticateAsPat($user, scopes: Scope::SubmitReferral))
            ->assertForbidden();
    });

    it('allows an authenticated user with the correct scope to see status of their application', function () {
        $user = $this->resolveActor('user');

        getJson(route('client.referrals.status', [
            'referral' => Application::factory()->approved()->create([
                'guid' => '21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98',
                'referred_by_id' => $user->id,
            ])->guid,
        ]), $this->authenticateAsPat($user, scopes: Scope::SubmitReferral))
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))
                ->status->toBe(ApplicationStatus::approved()->label)
                ->stage->toBe(ApplicationStage::active()->label)
                ->guid->toBe('21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98')
            );
    });
});
