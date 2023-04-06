<?php

namespace Tests\Feature\SimpleKyc;

use App\Nodifi\SimpleKyc\Exceptions\LoginFailedException;
use Illuminate\Http\Response;
use Sammyjo20\Saloon\Http\MockResponse;
use Sammyjo20\SaloonLaravel\Facades\Saloon;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\HasPayloads;
use Tests\TenantedTestCase;

/**
 * @group SimpleKyc
 */
class SimpleKycControllerTest extends TenantedTestCase
{
    use MatchesSnapshots;
    use HasPayloads;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actor = $this->resolveActor('admin');
    }

    /**
     * @test
     */
    public function it_searches_for_business_entities()
    {
        Saloon::fake([
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            new MockResponse($this->fixture('simplekyc-verify-api-response-search-nodifi'), 200),
        ]);

        $response = $this
            ->postJson(route('simplekyc.search'), [
                'searchTerm' => 'Nodifi',
            ], $this->authenticateAsActor())
            ->assertOk();

        $this->assertMatchesJsonSnapshot($response->json());
    }

    /**
     * @test
     */
    public function it_handles_a_login_failure()
    {
        Saloon::fake([
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-invalid-credentials'), 200),
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-invalid-credentials'), 200),
        ]);

        $this
            ->postJson(route('simplekyc.search'), [
                'searchTerm' => 'Nodifi',
            ], $this->authenticateAsActor())
            ->assertStatus(Response::HTTP_BAD_REQUEST);

        $this->expectException(LoginFailedException::class);
        $this
            ->withoutExceptionHandling()
            ->postJson(route('simplekyc.search'), [
                'searchTerm' => 'Nodifi',
            ], $this->authenticateAsActor());
    }

    public function it_handles_a_search_failure()
    {
    }

    public function it_handles_a_credentials_failure()
    {
    }

    public function it_handles_an_unauthorised_failure()
    {
    }

    public function it_handles_a_500_error()
    {
    }

    /**
     * @test
     */
    public function it_authorises_user()
    {
        $this
            ->postJson(route('simplekyc.search'), [
                'searchTerm' => 'Nodifi',
            ])
            ->assertUnauthorized();
    }
}
