<?php

declare(strict_types=1);

namespace App\Insights\ContentGenerators;

use App\Models\Application\InsightsKnowledgeBaseChange;
use App\Models\Application\InsightsKnowledgeBaseDocument;
use Illuminate\Support\Str;

class TemplateStringContentGenerator implements ContentGenerator
{
    public function content(InsightsKnowledgeBaseChange $change): string
    {
        return Str::squish(vsprintf('This is a `%s` %s for %s loans with lender `%s`: %s', [
            $change->name,
            filled($change->source) ? Str::of($change->source)->lower()->singular()->toString() : null,
            filled($change->applicant_type) && filled($change->loan_type) ? Str::of($change->applicant_type)->append(' ', $change->loan_type)->lower()->toString() : null,
            $change->lender,
            $change->summary,
        ]));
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
        return 'template-string';
    }
}
