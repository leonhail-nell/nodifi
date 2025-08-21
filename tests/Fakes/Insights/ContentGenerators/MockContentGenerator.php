<?php

declare(strict_types=1);

namespace Tests\Fakes\Insights\ContentGenerators;

use App\Insights\ContentGenerators\ContentGenerator;
use App\Models\Application\InsightsKnowledgeBaseChange;
use App\Models\Application\InsightsKnowledgeBaseDocument;

class MockContentGenerator implements ContentGenerator
{
    public function content(InsightsKnowledgeBaseChange $change): string
    {
        return $change->summary;
    }

    public function metadata(InsightsKnowledgeBaseDocument $document): array
    {
        return [];
    }

    public function name(): string
    {
        return 'mock';
    }
}
