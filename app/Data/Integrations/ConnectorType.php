<?php

declare(strict_types=1);

namespace App\Data\Integrations;

use App\Enums\LenderFeature;
use App\Lenders\Credentials\Credentials;
use App\Models\Application\ConnectorType as ConnectorTypeModel;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Support\Str;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptType;

#[TypeScript]
class ConnectorType extends Data implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function __construct(
        public int $id,
        public ?string $lenderSlug,
        public string $name,
        public string $description,
        public string $slug,
        #[TypeScriptType('string[]')]
        public array $fields,
        #[TypeScriptType('string[]')]
        public array $features,
    ) {
    }

    public static function fromConnectorType(ConnectorTypeModel $connectorType): self
    {
        return new self(
            $connectorType->id,
            $connectorType->lender?->slug,
            $connectorType->name,
            $connectorType->description,
            $connectorType->slug,
            call_user_func_array([Credentials::forConnectorType($connectorType), 'fields'], []),
            ConnectorType::supportedFeatures($connectorType)
        );
    }

    public static function supportedFeatures(ConnectorTypeModel $connectorType)
    {
        return collect(LenderFeature::cases())
            ->filter(fn ($feature) => $connectorType->supports($feature))
            ->map(fn ($feature) => Str::of($feature->name)->snake()->replace('_', ' ')->title())
            ->values()
            ->all();
    }
}
