<?php

declare(strict_types=1);

namespace App\Providers;

use App\Console\Commands\Insights\InsightsSync;
use App\Insights\ContentGenerators\ContentGenerator;
use App\Insights\ContentGenerators\TemplateStringContentGenerator;
use Illuminate\Foundation\Application;
use Illuminate\Support\ServiceProvider;

class InsightsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app
            ->when(InsightsSync::class)
            ->needs(ContentGenerator::class)
            ->give(function (Application $app) {
                return [
                    $app->make(TemplateStringContentGenerator::class),
                ];
            });
    }
}
