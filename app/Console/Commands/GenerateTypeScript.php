<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\TypeScriptTransformer\TypeScriptTransformer;
use Spatie\TypeScriptTransformer\TypeScriptTransformerConfig;
use Throwable;

class GenerateTypeScript extends Command
{
    protected $signature = 'app:generate-typescript';

    protected $description = 'Generates TypeScript types from PHP DTOs and enums.';

    public function handle(TypeScriptTransformerConfig $config): void
    {
        $this->info('Transforming PHP types to TypeScript typedefs for Vue.');
        $config->outputFile(resource_path('apps/nodifi-inertia/src/Types/generated.d.ts'));
        $config->writer(\App\TypeScriptTransformer\TypeWriter::class);
        $this->runTransformer($config);

        $this->info('Transforming PHP enums to TypeScript constants for Vue.');
        $config->outputFile(resource_path('apps/nodifi-inertia/src/Types/enums.ts'));
        $config->writer(\App\TypeScriptTransformer\EnumWriter::class);
        $this->runTransformer($config);

        $this->info('Transforming PHP types to TypeScript typedefs for React.');
        $config->outputFile(resource_path('packages/nodifi-ui/src/types/generated.d.ts'));
        $config->writer(\App\TypeScriptTransformer\TypeWriter::class);
        $this->runTransformer($config);

        $this->info('Transforming PHP enums to TypeScript constants for React.');
        $config->outputFile(resource_path('packages/nodifi-ui/src/types/enums.ts'));
        $config->writer(\App\TypeScriptTransformer\EnumWriter::class);
        $this->runTransformer($config);
    }

    private function runTransformer(TypeScriptTransformerConfig $config): void
    {
        $transformer = new TypeScriptTransformer($config);

        try {
            $transformer->transform();
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());
        }
    }
}
