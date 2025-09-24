<?php

declare(strict_types=1);

namespace App\Providers;

use App\Console\Commands\Insights\InsightsSync;
use App\Insights\ContentGenerators\ContentGenerator;
use App\Insights\ContentGenerators\TemplateStringContentGenerator;
use App\Insights\Processors\EquifaxAccountInsightsProcessor;
use App\Insights\Processors\EquifaxAddressInsightsProcessor;
use App\Insights\Processors\EquifaxCreditScoreInsightsProcessor;
use App\Insights\Processors\EquifaxDriversLicenceInsightsProcessor;
use App\Insights\Processors\EquifaxEmploymentInsightsProcessor;
use Illuminate\Foundation\Application;
use Illuminate\Support\ServiceProvider;

class InsightsServiceProvider extends ServiceProvider
{
    public const string INSIGHT_PROCESSORS_TAG = 'insight-processors';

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

        $this->app->tag([
            EquifaxAddressInsightsProcessor::class,
            EquifaxDriversLicenceInsightsProcessor::class,
            EquifaxAccountInsightsProcessor::class,
            EquifaxEmploymentInsightsProcessor::class,
            EquifaxCreditScoreInsightsProcessor::class,
        ], self::INSIGHT_PROCESSORS_TAG);
    }
}
