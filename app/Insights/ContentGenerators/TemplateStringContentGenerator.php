<?php

declare(strict_types=1);

namespace App\Insights\ContentGenerators;

use App\Models\Application\InsightsKnowledgeBaseChange;
use App\Models\Application\InsightsKnowledgeBaseDocument;

class TemplateStringContentGenerator implements ContentGenerator
{
    public function content(InsightsKnowledgeBaseChange $change): string
    {
        return vsprintf('This is the `%s` policy for `%s`: %s', [
            $change->name,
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
