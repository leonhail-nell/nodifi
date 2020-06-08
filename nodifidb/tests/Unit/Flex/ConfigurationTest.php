<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

use App\Models\Flex\Flow;
use Illuminate\Support\Facades\Storage;

class ConfigurationTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void {
        parent::setUp();

        $this->artisan('migrate', ['--path' => 'database/migrations/tenant']);

        $this->seed('FlexSeeder');
    }
    /**
     * A basic test example.
     *
     * @return void
     */
    public function testExample()
    {
        // currently the only flow in the config example that the database has
        $flow = Flow::where('slug', 'flex-1-test-1')->first();

        Storage::disk('local')->put('flex/tests/config.json', json_encode(Flow::config($flow->id)));
        $this->assertTrue(true);
    }
}
