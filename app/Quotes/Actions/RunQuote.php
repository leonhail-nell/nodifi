<?php

declare(strict_types=1);

namespace App\Quotes\Actions;

use App\Quotes\Data\Output;
use App\Quotes\Helpers\Quote;

class RunQuote
{
    public function __invoke(array $input): array
    {
        return Output::fromArray(Quote::getResults($input) + [
            'inputs' => $input,
        ])->toArray();
    }
}
