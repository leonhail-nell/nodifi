<?php

declare(strict_types=1);

namespace App\Insights\Parser;

enum ParserState
{
    case AWAITING_TAG;

    case IN_SCRATCHPAD;

    case IN_RESPONSE;
}
