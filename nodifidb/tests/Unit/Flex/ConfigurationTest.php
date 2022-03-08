<?php

namespace Tests\Unit\Flex;

use App\Http\Helpers\Console;
use App\Models\Flex\Flow;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ConfigurationTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();

        $this->markTestSkipped('Needs to be migrated to modern testing structure.');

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
        $fileOutputPath = 'flex/tests/config.json';

        // currently the only flow in the config example that the database has

        $flow = Flow::find(1);

        Storage::disk('local')->put($fileOutputPath, Flow::configuration($flow->id));

        Console::info('File output: '.Storage::url("app/$fileOutputPath"), false);

        $this->assertTrue(true);
    }
}
