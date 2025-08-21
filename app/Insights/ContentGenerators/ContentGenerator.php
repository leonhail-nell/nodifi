<?php

declare(strict_types=1);

namespace App\Insights\ContentGenerators;

use App\Models\Application\InsightsKnowledgeBaseChange;
use App\Models\Application\InsightsKnowledgeBaseDocument;

interface ContentGenerator
{
    /**
     * The name of the content generator to be used from the console
     */
    public function name(): string;

    /**
     * Returns the content of the insight to be synced to the Bedrock KnowledgeBase
     */
    public function content(InsightsKnowledgeBaseChange $change): string;

    /**
     * Returns the metadata of the insight to be synced to the Bedrock KnowledgeBase
     */
    public function metadata(InsightsKnowledgeBaseDocument $document): array;
}
