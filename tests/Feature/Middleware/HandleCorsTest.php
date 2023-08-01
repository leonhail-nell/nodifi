<?php

declare(strict_types=1);

namespace Tests\Feature\Middleware;

use App\Http\Middleware\HandleCors;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class HandleCorsTest extends TestCase
{
    /**
     * @test
     */
    public function it_has_allow_all_headers_on_excepted_routes(): void
    {
        Route::get('/test-route', fn () => 'All good!')
            ->middleware(HandleCors::class);

        config(['cors.excepted_routes' => ['/test-route']]);
        config(['cors.allowed_origins' => ['https://example.com/']]);

        $this->get('/test-route', [
            'Origin' => 'https://this-could-be-anything.com/',
        ])
            ->assertOk()
            ->assertContent('All good!')
            ->assertHeader('Access-Control-Allow-Origin', 'https://this-could-be-anything.com/')
            ->assertHeader('Access-Control-Allow-Methods', 'PATCH, GET, POST, PUT, OPTIONS, DELETE')
            ->assertHeader('Access-Control-Allow-Headers', '*,Authorization');
    }

    /**
     * @test
     */
    public function it_has_allow_origin_headers_on_non_excepted_routes(): void
    {
        Route::get('/test-route', fn () => 'All good!')
            ->middleware(HandleCors::class);

        config(['cors.excepted_routes' => ['/not-this-route']]);
        config(['cors.allowed_origins' => ['http://localhost/']]);

        $this->get('/test-route', [
            'Origin' => 'http://localhost/',
        ])
            ->assertOk()
            ->assertContent('All good!')
            ->assertHeader('Access-Control-Allow-Origin', 'http://localhost/')
            ->assertHeaderMissing('Access-Control-Allow-Methods')
            ->assertHeaderMissing('Access-Control-Allow-Headers');
    }
}
