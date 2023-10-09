<?php

declare(strict_types=1);

namespace Tests\Unit\Auth;

use App\Auth\MyCrmGuard;
use App\User;
use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Route;
use Tests\TenantedTestCase;

class MyCrmGuardTest extends TenantedTestCase
{
    private string $token = 'eyJraWQiOiJvRmNwTFRJZVkxd1RNTWxBT3k3SVl4Z2hMeHU5QUhDdEZVVnA3bVlqdUtBIiwiYWxnIjoiUlMyNTYifQ.eyJ2ZXIiOjEsImp0aSI6IkFULkFLU1NCbEVhS1hUdTRETTNPdTM1THMwdmw5T0tWbFBZUVBTbUFUUVozVHciLCJpc3MiOiJodHRwczovL3NpdC1hdXRoLm15Y3JtLmZpbmFuY2Uvb2F1dGgyL2F1c3FpN2ppeDdBYXpvVU05MGg3IiwiYXVkIjoiYXBpOi8vc2l0Lm15Y3JtIiwic3ViIjoiRkFTVFRlc3RCcm9rZXJAZ21haWwuY29tIiwiaWF0IjoxNjk2MzEzMjc3LCJleHAiOjE2OTYzMTY4NzcsImNpZCI6IjBvYW82bTAyaWZlMUx4Y09wMGg3IiwidWlkIjoiMDB1MTFldWY4MWloRThMSFAwaDgiLCJzY3AiOlsicHJvZmlsZSIsImVtYWlsIiwib3BlbmlkIl0sImF1dGhfdGltZSI6MTY5NjMxMzI3NSwiZmFtaWx5SWQiOjMyNDMyNzksImdyb3VwcyI6WyJTSVQuQWR2aXNlciIsIkV2ZXJ5b25lIl19.gwlEtAfDQi7_DSAmkNGKoXnN4B1RWK3Vh5fcmT7fb4PJ8-oDivWm3BOj9oqnC8jmTPUCVOEQG08yOnfWjBt_i1GcDLhuouxS0et5KRUONQruqNCPXJgFY-cSzz5SqLTmEvOc4iKnXNn29L2Pca1nRxDgUjRQGZTZuMy0RHy9n22J3OR6re0GMzH567OnvJTYPvYOjhhMpW4UV09wKo06NORqQIAv5mhKx6Qz4-qeDGCKRAg4_OP7a-8jxB0pcVZ1KIsBngdxwV5HS-Qtxso0fhV_NXkto-iqOmccurFuBIif434DNWTegMmoUcRR9-di0KA2QEvHWvrHyg7kfRVbeQ';
    private int $tokenIssued = 1696313277;
    private int $tokenExpires = 1696316877;

    /** @test */
    public function it_validates_mycrm_tokens()
    {
        JWT::$timestamp = rand($this->tokenIssued, $this->tokenExpires);

        $user = User::factory()->active()->create([
            'email' => 'FASTTestBroker@gmail.com',
        ]);

        $guard = new MyCrmGuard($this->token);

        $this->assertSame($user->email, $guard->user()->email);

    }

    /** @test */
    public function it_rejects_inactive_users_with_valid_tokens()
    {
        JWT::$timestamp = rand($this->tokenIssued, $this->tokenExpires);

        User::factory()->create([
            'email' => 'FASTTestBroker@gmail.com',
        ]);

        $guard = new MyCrmGuard($this->token);

        $this->assertNull($guard->user());

    }

    /** @test */
    public function it_rejects_expired_tokens()
    {
        JWT::$timestamp = null;

        User::factory()->active()->create([
            'email' => 'FASTTestBroker@gmail.com',
        ]);

        $guard = new MyCrmGuard($this->token);

        $this->assertNull($guard->user());
    }

    /** @test */
    public function it_returns_null_if_user_does_not_exist()
    {
        JWT::$timestamp = rand($this->tokenIssued, $this->tokenExpires);

        User::factory()->create([
            'email' => 'missinguser@lmg.broker',
        ]);

        $guard = new MyCrmGuard($this->token);

        $this->assertNull($guard->user());
    }

    /** @test */
    public function it_denies_a_request_with_no_token()
    {
        Route::get('/test-request-identification', fn () => 'response')->middleware('auth:mycrm');

        $this->getJson('/test-request-identification')->assertUnauthorized();
    }

    /** @test */
    public function it_denies_a_request_with_an_expired_token()
    {
        JWT::$timestamp = null;

        Route::get('/test-request-identification', fn () => 'response')->middleware('auth:mycrm');

        $this->getJson('/test-request-identification', [
            'Authorization' => "Bearer {$this->token}",
        ])->assertUnauthorized();
    }

    /** @test */
    public function it_allows_an_unexpired_token()
    {
        JWT::$timestamp = rand($this->tokenIssued, $this->tokenExpires);

        User::factory()->active()->create([
            'email' => 'FASTTestBroker@gmail.com',
        ]);

        Route::get('/test-request-identification', fn () => 'response')->middleware('auth:mycrm');

        $this->getJson('/test-request-identification', [
            'Authorization' => "Bearer {$this->token}",
        ])->assertOk();
    }
}
