<?php

namespace Tests\Feature\Authentication;

use App\Jobs\RevokePassportTokens;
use App\User;
use Illuminate\Support\Facades\Bus;
use Laravel\Passport\Passport;
use Laravel\Passport\RefreshToken;
use Laravel\Passport\Token;
use PHPUnit\Framework\Attributes\Test;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

class TokenRevocationTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;

    #[Test]
    public function it_revokes_tokens_for_a_user(): void
    {
        Passport::actingAs($user = User::factory()->active()->create([
            'username' => 'testing.jonny.revoker',
        ]));

        $this->authenticateAs($user);

        $this->assertFalse(Token::firstWhere('user_id', $user->id)->revoked);

        RevokePassportTokens::dispatch($user);

        $this->assertTrue(($token = Token::firstWhere('user_id', $user->id))->revoked);
        $this->assertTrue(RefreshToken::firstWhere('access_token_id', $token->id)->revoked);
    }

    #[Test]
    public function it_dispatches_a_job_if_user_is_deactivated(): void
    {
        Bus::fake();

        $user = User::factory()->active()->create([
            'username' => 'testing.jonny.revoker',
        ]);

        $user->update(['active' => 0]);

        Bus::assertDispatched(RevokePassportTokens::class);
    }

    #[Test]
    public function it_handles_active_set_as_boolean(): void
    {
        Bus::fake();

        $user = User::factory()->active()->create([
            'username' => 'testing.jonny.revoker',
        ]);

        $user->update(['active' => false]);

        Bus::assertDispatched(RevokePassportTokens::class);
    }

    #[Test]
    public function it_does_not_dispatch_for_other_active_values(): void
    {
        Bus::fake();

        $user = User::factory()->active()->create([
            'username' => 'testing.jonny.revoker',
        ]);

        $user->update(['active' => 1]);

        Bus::assertNotDispatched(RevokePassportTokens::class);
    }
}
