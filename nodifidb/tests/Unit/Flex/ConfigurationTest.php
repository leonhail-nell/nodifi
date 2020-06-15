<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

use App\Models\Flex\Flow;
use Illuminate\Support\Facades\Storage;

use App\Helpers\Console;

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
        $fileOutputPath = "flex/tests/config.json";
        
        // currently the only flow in the config example that the database has
        
        $flow = Flow::where('slug', 'flex-1-test-1')->first();

        Storage::disk('local')->put($fileOutputPath, json_encode(Flow::config($flow->id)));
        
        Console::info("File output: ".Storage::url("app/$fileOutputPath"));
        
        $this->assertTrue(true);
    }
}
