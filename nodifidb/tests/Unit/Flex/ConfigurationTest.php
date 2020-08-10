<?php

namespace Tests\Unit\Flex;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

use App\Models\Flex\Flow;
use Illuminate\Support\Facades\Storage;

use App\Http\Helpers\Console;

class ConfigurationTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void {
        parent::setUp();

        $this->artisan('migrate', ['--path' => 'database/migrations/tenant']);

        $this->seed('FlexSeeder');
        $this->seed('FlowSeeder');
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

        Storage::disk('local')->put($fileOutputPath, Flow::configuration($flow->id));

        Console::info("File output: ".Storage::url("app/$fileOutputPath"), false);

        $this->assertTrue(true);
    }
}
