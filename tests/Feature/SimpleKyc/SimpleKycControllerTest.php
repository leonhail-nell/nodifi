<?php

namespace Tests\Feature\SimpleKyc;

use App\Nodifi\SimpleKyc\Exceptions\LoginFailedException;
use App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException;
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

    /**
     * @test
     */
    public function it_handles_a_search_failure()
    {
        Saloon::fake([
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            new MockResponse($this->fixture('simplekyc-verify-api-response-invalid'), 400),
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            new MockResponse($this->fixture('simplekyc-verify-api-response-invalid'), 400),
        ]);

        $this
            ->postJson(route('simplekyc.search'), [
                'searchTerm' => 'Nodifi',
            ], $this->authenticateAsActor())
            ->assertStatus(Response::HTTP_BAD_REQUEST);

        $this->expectException(SimpleKycClientException::class);
        $this
            ->withoutExceptionHandling()
            ->postJson(route('simplekyc.search'), [
                'searchTerm' => 'Nodifi',
            ], $this->authenticateAsActor());
    }

    /**
     * @test
     */
    public function it_handles_a_credentials_failure()
    {
        Saloon::fake([
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-invalid-subscription-key'), 401),
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-invalid-subscription-key'), 401),
        ]);

        $this
            ->postJson(route('simplekyc.search'), [
                'searchTerm' => 'Nodifi',
            ], $this->authenticateAsActor())
            ->assertStatus(Response::HTTP_BAD_REQUEST);

        $this->expectException(SimpleKycClientException::class);
        $this
            ->withoutExceptionHandling()
            ->postJson(route('simplekyc.search'), [
                'searchTerm' => 'Nodifi',
            ], $this->authenticateAsActor());
    }

    /**
     * @test
     */
    public function it_handles_an_unauthorised_failure()
    {
        Saloon::fake([
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            new MockResponse($this->fixture('simplekyc-verify-api-response-unauthorised'), 401),
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            new MockResponse($this->fixture('simplekyc-verify-api-response-unauthorised'), 401),
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            new MockResponse($this->fixture('simplekyc-verify-api-response-unauthorised'), 401),
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            new MockResponse($this->fixture('simplekyc-verify-api-response-unauthorised'), 401),
        ]);

        $this
            ->postJson(route('simplekyc.search'), [
                'searchTerm' => 'Nodifi',
            ], $this->authenticateAsActor())
            ->assertStatus(Response::HTTP_BAD_REQUEST);

        $this->expectException(SimpleKycClientException::class);
        $this
            ->withoutExceptionHandling()
            ->postJson(route('simplekyc.search'), [
                'searchTerm' => 'Nodifi',
            ], $this->authenticateAsActor());
    }

    /**
     * @test
     */
    public function it_handles_a_500_error()
    {
        Saloon::fake([
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            new MockResponse($this->fixture('simplekyc-verify-api-response-error'), 401),
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            new MockResponse($this->fixture('simplekyc-verify-api-response-error'), 401),
        ]);

        $this
            ->postJson(route('simplekyc.search'), [
                'searchTerm' => 'Nodifi',
            ], $this->authenticateAsActor())
            ->assertStatus(Response::HTTP_BAD_REQUEST);

        $this->expectException(SimpleKycClientException::class);
        $this
            ->withoutExceptionHandling()
            ->postJson(route('simplekyc.search'), [
                'searchTerm' => 'Nodifi',
            ], $this->authenticateAsActor());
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
