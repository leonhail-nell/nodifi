<?php

declare(strict_types=1);

namespace App\Insights\Data\TraceInputs;

use App\Insights\Data\TraceInputData;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Pipelines\KnowledgeBaseRagContext;
use App\Nodifi\BrokerBible\Enums\ApplicationType;

class RetrieveQueriesInputData extends TraceInputData
{
    public function __construct(
        /** @var string[]|null */
        public ?array $decomposedQueries,
        public ?KnowledgeBase $knowledgeBase,
        public ?ApplicationType $applicationType,
        public ?int $numberOfResults,
    ) {}

    public static function fromKnowledgeBaseRagContext(KnowledgeBaseRagContext $context): self
    {
        return new self(
            decomposedQueries: $context->decomposedQueries,
            knowledgeBase: $context->knowledgeBase,
            applicationType: $context->applicationType,
            numberOfResults: $context->numberOfRetrievalResults,
        );
    }
}
