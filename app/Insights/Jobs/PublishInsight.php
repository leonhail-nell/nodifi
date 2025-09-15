<?php

declare(strict_types=1);

namespace App\Insights\Jobs;

use App\Insights\Data\Insight;
use App\Insights\Enums\DataSource;
use App\Insights\Enums\InsightType;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\Application;
use App\Models\Application as Models;
use App\Models\Model;
use App\Providers\InsightsServiceProvider;
use Illuminate\Bus\Queueable;
use Illuminate\Container\Attributes\Tag;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

final class PublishInsight implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(
        private readonly Application $toApplication,
        private readonly DataSource $from,
        private readonly InsightType $for,
        private readonly Model $with,
    ) {}

    /** @param iterable<\App\Insights\Contracts\InsightProcessor> $processors */
    public function handle(
        #[Tag(InsightsServiceProvider::INSIGHT_PROCESSORS_TAG)] iterable $processors,
    ): void {
        foreach ($processors as $processor) {
            if (! $processor->supports($this->from, $this->for)) {
                continue;
            }

            $this->createOrReplaceInsights($processor->process($this->with));
        }
    }

    private function createOrReplaceInsights(Collection $insights): void
    {
        DB::transaction(function () use ($insights) {
            // Remove old insights
            $this
                ->toApplication
                ->insights()
                ->dataSource($this->from)
                ->type($this->for)
                ->delete();

            // Create new insights
            $this
                ->toApplication
                ->insights()
                ->saveMany($insights
                    ->map(fn (Insight $insight) => Models\Insight::make([
                        'data_source' => $this->from,
                        'type' => $this->for,
                        'data' => $insight,
                    ]))
                );
        });
    }
}
