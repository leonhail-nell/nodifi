<?php

namespace Tests\Feature;

use App\Http\Middleware\IdentifyRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Tests\TenantedTestCase;

class IdentifyRequestTest extends TenantedTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::get('/test-request-identification', fn () => 'response')->middleware(IdentifyRequest::class);
    }

    protected function tearDown(): void
    {
        Str::createUuidsNormally();

        parent::tearDown();
    }

    /** @test */
    public function it_identifies_a_request(): void
    {
        Str::createUuidsUsing(fn () => 'totally-random-string');

        $this
            ->get('/test-request-identification')
            ->assertOk()
            ->assertHeader('X-Request-ID', 'totally-random-string');
    }

    /** @test */
    public function it_only_identifies_a_request_when_requested(): void
    {
        $this->withoutMiddleware(IdentifyRequest::class);

        $this
            ->get('/test-request-identification')
            ->assertOk()
            ->assertHeaderMissing('X-Request-ID');
    }

    /** @test */
    public function it_does_not_override_a_request_id_if_already_set(): void
    {
        $this
            ->withHeader('X-Request-ID', 'this is the request id')
            ->get('/test-request-identification')
            ->assertOk()
            ->assertHeader('X-Request-ID', 'this is the request id');
    }

    /** @test */
    public function it_set_the_request_id_on_the_request(): void
    {
        Str::createUuidsUsing(fn () => 'totally-random-id');

        Route::get('/another-test-request', function (Request $request) {
            return $request->header('X-Request-ID');
        })->middleware(IdentifyRequest::class);

        $this
            ->get('/another-test-request')
            ->assertOk()
            ->assertSee('totally-random-id');
    }
}
