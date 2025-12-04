<?php

declare(strict_types=1);

namespace App\Insights\ContentGenerators;

use App\Models\Application\InsightsKnowledgeBaseChange;
use App\Models\Application\InsightsKnowledgeBaseDocument;
use Illuminate\Support\Str;
use Stringable;

class PreserveNewlineContentGenerator implements ContentGenerator
{
    private const array EXCLUDED_LABELS = [
        'Expand to See More',
        'Expand for Full List',
    ];

    public function content(InsightsKnowledgeBaseChange $change): string
    {
        return Str::of(
            vsprintf('This is a %s for %s loans with lender %s for %s', [
                filled($change->source) ? Str::of($change->source)->lower()->singular()->toString() : null,
                filled($change->applicant_type) && filled($change->loan_type) ? Str::of($change->applicant_type)->append(' ', $change->loan_type)->lower()->toString() : null,
                $change->lender,
                $change->name,
            ]))
            ->squish()
            ->when(filled($change->label) && ! in_array($change->label, self::EXCLUDED_LABELS, true),
                fn (Stringable $str) => $str
                    ->append(PHP_EOL.PHP_EOL)
                    ->append('# Summary')
                    ->append(PHP_EOL)
                    ->append((string) $change->label)
            )
            ->when(filled($change->summary),
                fn (Stringable $str) => $str
                    ->append(PHP_EOL.PHP_EOL)
                    ->append('# Details')
                    ->append(PHP_EOL)
                    ->append((string) $change->summary))
            ->toString();
    }

    public function metadata(InsightsKnowledgeBaseDocument $document): array
    {
        return collect($document->getAttributes())
            ->except(['id', 'hash_id', 'classification', 'industry', 'content', 'created_at', 'updated_at', 'deleted_at'])
            ->map(fn ($value) => $value === '' ? null : $value)
            ->filter()
            ->toArray();
    }

    public function name(): string
    {
        return 'preserve-newline';
    }
}
