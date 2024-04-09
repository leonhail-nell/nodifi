<?php

declare(strict_types=1);

namespace App\Data\Concerns;

use Spatie\LaravelData\DataPipeline;
use Spatie\LaravelData\DataPipes\DefaultValuesDataPipe;
use Spatie\LaravelData\DataPipes\MapPropertiesDataPipe;

trait ResolvesFromRequests
{
    public static function pipeline(): DataPipeline
    {
        // Removes the validation, authorization, and casting that runs
        // automatically on requests as we use Laravel to implement
        // these features and not this data package.
        return DataPipeline::create()
            ->into(static::class)
            ->through(MapPropertiesDataPipe::class)
            ->through(DefaultValuesDataPipe::class);
    }
}
