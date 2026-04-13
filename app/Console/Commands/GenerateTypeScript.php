<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\TypeScriptTransformer\EnumWriter;
use App\TypeScriptTransformer\TypeWriter;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Spatie\TypeScriptTransformer\TypeScriptTransformer;
use Spatie\TypeScriptTransformer\TypeScriptTransformerConfig;
use Throwable;

#[Signature('app:generate-typescript')]
#[Description('Generates TypeScript types from PHP DTOs and enums.')]
class GenerateTypeScript extends Command
{
    public function handle(TypeScriptTransformerConfig $config): void
    {
        $this->info('Transforming PHP types to TypeScript typedefs for React.');
        $config->outputFile(resource_path('packages/nodifi-types/src/generated.d.ts'));
        $config->writer(TypeWriter::class);
        $this->runTransformer($config);

        $this->info('Transforming PHP enums to TypeScript constants for React.');
        $config->outputFile(resource_path('packages/nodifi-types/src/enums.ts'));
        $config->writer(EnumWriter::class);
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
