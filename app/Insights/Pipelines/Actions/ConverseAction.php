<?php

declare(strict_types=1);

namespace App\Insights\Pipelines\Actions;

use App\Insights\Pipelines\KnowledgeBaseRagContext;

final class ConverseAction
{
    public function __construct(
        private ConverseWithBedrockAction $converseWithBedrock,
    ) {}

    public function __invoke(KnowledgeBaseRagContext $context)
    {
        if ($context->stream) {
            return $this->converseWithBedrock->converseStream($context);
        }

        return $this->converseWithBedrock->converse($context);
    }
}
