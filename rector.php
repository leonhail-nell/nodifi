<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use RectorLaravel\Rector\ClassMethod\AddGenericReturnTypeToRelationsRector;

return RectorConfig::configure()
    ->withPaths([
        /* __DIR__.'/tests', */
        __DIR__.'/app',
        /* __DIR__.'/database', */
    ])
    ->withRules([
        AddGenericReturnTypeToRelationsRector::class,
    ]);
