<?php

declare(strict_types=1);

namespace App\Integrations\Datadog\Enums;

enum SpanKind: string
{
    case Agent = 'agent';

    case Embedding = 'embedding';

    case Llm = 'llm';

    case Retrieval = 'retrieval';

    case Task = 'task';

    case Tool = 'tool';

    case Workflow = 'workflow';
}
