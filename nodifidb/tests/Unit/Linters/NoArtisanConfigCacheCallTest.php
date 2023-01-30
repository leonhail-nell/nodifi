<?php

namespace Tests\Unit\Linters;

use App\Support\Linting\Linters\NoArtisanConfigCacheCall;
use PHPUnit\Framework\TestCase;
use Tighten\TLint\TLint;

class NoArtisanConfigCacheCallTest extends TestCase
{
    /** @test */
    public function catches_direct_usage_of_artisan_call_with_config_clear_function()
    {
        $file = <<<'file'
        <?php
        Artisan::call('config:cache');
        file;

        $lints = (new TLint)->lint(
            new NoArtisanConfigCacheCall($file)
        );

        $this->assertEquals(2, $lints[0]->getNode()->getLine());
    }

    /** @test */
    public function catch_multiple_direct_usage_of_artisan_call_config_clear_function()
    {
        $file = <<<'file'
        <?php
        Artisan::call('config:cache');
        Artisan::call('storage:link');
        Artisan::call('schedule:run');
        Artisan::call('config:cache');
        Artisan::call('passport:install');
        Artisan::call('config:cache');
        file;

        $lints = (new TLint)->lint(
            new NoArtisanConfigCacheCall($file)
        );

        $this->assertCount(3, $lints);
        $this->assertEquals(2, $lints[0]->getNode()->getLine());
        $this->assertEquals(5, $lints[1]->getNode()->getLine());
        $this->assertEquals(7, $lints[2]->getNode()->getLine());
    }

    /**
     * @test
     *
     * @dataProvider artisanCommandsProvider
     */
    public function only_catch_direct_usage_of_artisan_call_config_clear_function(string $command, bool $shouldPrompt)
    {
        $file = <<<file
        <?php
        $command
        file;

        $lints = (new TLint)->lint(
            new NoArtisanConfigCacheCall($file)
        );

        $this->assertSame($shouldPrompt, ! empty($lints));
    }

    public function artisanCommandsProvider(): array
    {
        return [
            'config:cache' => ["Artisan::call('config:cache');", true],
            'schedule:run' => ["Artisan::call('schedule:run');", false],
            'storage:link' => ["Artisan::call('storage:link');", false],
            'passport:install' => ["Artisan::call('passport:install');", false],
            'migrate:fresh' => ["Artisan::call('migrate:fresh');", false],
            'tenancy:install' => ["Artisan::call('tenancy:install');", false],
            'config:call' => ["Artisan::call('config:call');", false],
            'config:cache but from env' => ["env('config:cache');", false],
            'config:cache but from env' => ["env('config:cache');", false],
        ];
    }
}
