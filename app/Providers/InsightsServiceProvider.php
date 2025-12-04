<?php

declare(strict_types=1);

namespace App\Providers;

use App\Console\Commands\Insights\InsightsSync;
use App\Insights\ContentGenerators\ContentGenerator;
use App\Insights\ContentGenerators\PreserveNewlineContentGenerator;
use App\Insights\ContentGenerators\TemplateStringContentGenerator;
use App\Insights\Publishers\EquifaxAccountInsightsPublisher;
use App\Insights\Publishers\EquifaxAddressInsightsPublisher;
use App\Insights\Publishers\EquifaxCreditScoreInsightsPublisher;
use App\Insights\Publishers\EquifaxDriversLicenceInsightsPublisher;
use App\Insights\Publishers\EquifaxEmploymentInsightsPublisher;
use Illuminate\Foundation\Application;
use Illuminate\Support\ServiceProvider;

class InsightsServiceProvider extends ServiceProvider
{
    public const string INSIGHT_PUBLISHERS_TAG = 'insight-publishers';

    public function register(): void
    {
        $this->app
            ->when(InsightsSync::class)
            ->needs(ContentGenerator::class)
            ->give(function (Application $app) {
                return [
                    $app->make(TemplateStringContentGenerator::class),
                    $app->make(PreserveNewlineContentGenerator::class),
                ];
            });

        $this->app->tag([
            EquifaxAddressInsightsPublisher::class,
            EquifaxDriversLicenceInsightsPublisher::class,
            EquifaxAccountInsightsPublisher::class,
            EquifaxEmploymentInsightsPublisher::class,
            EquifaxCreditScoreInsightsPublisher::class,
        ], self::INSIGHT_PUBLISHERS_TAG);
    }
}
