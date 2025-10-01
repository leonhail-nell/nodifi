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
        return vsprintf('This is a `%s` %s for `%s`: %s', [
            $change->name,
            filled($change->source) ? Str::of($change->source)->lower()->singular()->toString() : null,
            $change->lender,
            $change->summary,
        ]);
    }

    public function metadata(InsightsKnowledgeBaseDocument $document): array
    {
        return collect($document->getAttributes())
            ->except(['id', 'hash_id', 'content', 'created_at', 'updated_at', 'deleted_at'])
            ->toArray();
    }

    public function name(): string
    {
        return 'template-string';
    }
}
