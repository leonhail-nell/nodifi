<?php

declare(strict_types=1);

namespace App\Insights\Jobs;

use App\Insights\Data;
use App\Insights\Enums\DataSource;
use App\Insights\Enums\InsightType;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application as Models;
use App\Models\Application\Contracts\CanHaveInsights;
use App\Models\Application\Contracts\FamResource;
use App\Models\Model as BaseModel;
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
        private readonly CanHaveInsights&FamResource $to,
        private readonly DataSource $from,
        private readonly InsightType $for,
        private readonly BaseModel $withDataFrom,
    ) {}

    /** @param iterable<\App\Insights\Contracts\InsightPublisher> $processors */
    public function handle(
        #[Tag(InsightsServiceProvider::INSIGHT_PUBLISHERS_TAG)] iterable $processors,
    ): void {
        foreach ($processors as $processor) {
            if (! $processor->supports($this->from, $this->for)) {
                continue;
            }

            $processor
                ->extract($this->withDataFrom)
                ->pipeThrough([$this->createOrReplaceInsights(...)])
                ->each($processor->apply(...));
        }
    }

    /**
     * @param  \Illuminate\Support\Collection<\App\Insights\Data\Insight>  $insights
     * @return \Illuminate\Support\Collection<\App\Models\Application\Insight>
     */
    private function createOrReplaceInsights(Collection $insights): Collection
    {
        return DB::transaction(function () use ($insights) {
            // Remove old insights
            Models\Insight::destroy(
                $this
                    ->to
                    ->insights
                    ->filter(fn (Models\Insight $insight) => $insight->data_source === $this->from)
                    ->filter(fn (Models\Insight $insight) => $insight->type === $this->for)
            );

            /**
             * Create new insights
             *
             * @var \Illuminate\Support\Collection<\App\Models\Application\Insight>
             */
            return $insights
                ->map(fn (Data\Insight $insight) => $this
                    ->to
                    ->insights()
                    ->create([
                        'application_id' => $this->to->application?->id,
                        'data_source' => $this->from,
                        'type' => $this->for,
                        'data' => $insight,
                    ])
                );
        });
    }
}
