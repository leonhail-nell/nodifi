<?php

declare(strict_types=1);

namespace App\Insights\Enums;

enum Insight: string
{
    case KnowledgeBase = 'KnowledgeBase';

    case Quote = 'Quote';

    case Bid = 'Bid';
}
