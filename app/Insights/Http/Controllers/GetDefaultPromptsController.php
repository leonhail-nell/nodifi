<?php

declare(strict_types=1);

namespace App\Insights\Http\Controllers;

use App\Insights\Data\Responses\DefaultPromptsData;

final readonly class GetDefaultPromptsController
{
    public function __invoke(): DefaultPromptsData
    {
        return DefaultPromptsData::fromPrompts();
    }
}
