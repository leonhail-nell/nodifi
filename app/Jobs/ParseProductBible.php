<?php

namespace App\Jobs;

use App\Jobs\Concerns\TagsJobs;
use App\Models\Knowledge\Lender;
use App\Nodifi\BrokerBible\DocumentConfig;
use App\Nodifi\BrokerBible\Parser;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Arr;

class ParseProductBible implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    protected Parser $parser;

    public function __construct(
        protected DocumentConfig $config,
    ) {
        $this->parser = Parser::make($this->config);
    }

    public function handle(): void
    {
        tap($this->parser)
            ->parse()
            ->records()
            ->each(fn ($record) => $this->createLender($record));
    }

    private function createLender(array $record): void
    {
        $lender = Lender::updateOrCreate([
            'name' => Arr::get($record, 'lender.name'),
        ], [
            'logo' => Arr::get($record, 'lender.logo'),
        ]);

        $lender->update([
            'categories' => [
                'prime' => $this->resolveCategory($lender, $record, 'prime'),
                'midprime' => $this->resolveCategory($lender, $record, 'midprime'),
                'subprime' => $this->resolveCategory($lender, $record, 'subprime'),
                'classification' => array_filter(array_unique(
                    array_merge($lender->categories['classification'] ?? [], [$this->config->category?->name])
                )),
                'industry' => array_filter(array_unique(
                    array_merge($lender->categories['industry'] ?? [], [$this->config->industry?->name])
                )),
            ],
            'applicant_types' => array_unique(
                array_merge($lender->applicant_types ?: [], [$this->parser->applicantType()])
            ),
            'loan_types' => array_filter(array_unique(
                array_merge($lender->loan_types ?: [], [$this->parser->loanType()])
            )),
            'centrelink_only' => $lender->centrelink_only ?: Arr::get($record, 'lender.centrelink_only') ?: false,
            'active_from' => $lender->active_from ?: Arr::get($record, 'lender.active_from'),
        ]);

        data_get($record, 'facets')->each(
            fn (array $facet) => $lender->facets()->create(Arr::except($facet, 'source'))
        );
    }

    private function resolveCategory(Lender $lender, array $record, string $key): bool
    {
        $value = Arr::get($lender->categories ?? [], $key);
        $record = Arr::get($record, "lender.categories.{$key}");

        if (! is_null($value)) {
            return $value;
        }

        // Should the lender already be flagged true for this category but a
        // different applicant type, the status should not be changed now.
        if ($value === true && $record === false) {
            return $value;
        }

        if (is_bool($record)) {
            return $record;
        }

        return false;
    }
}
