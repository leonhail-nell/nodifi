<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Data\Responses;

use App\Data\Data;
use App\Enablement\DirectIntegrations\Support\SupportedDirectIntegration;
use App\Enums\LenderFeature;
use App\Enums\LenderSlug;
use App\Models\Application\Lender;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class SupportedLenderData extends Data
{
    public function __construct(
        public string $name,
        public LenderSlug $slug,
        public bool $supportsConsumerSecured,
        public bool $supportsConsumerUnsecured,
        public bool $supportsCommercialSecured,
        public bool $supportsCommercialUnsecured,
    ) {}

    /**
     * @param  SupportedDirectIntegration[]  $supportedDirectIntegrations
     */
    public static function fromSupportedDirectIntegrations(array $supportedDirectIntegrations): array
    {
        $lenders = Lender::query()
            ->whereIn('slug', collect($supportedDirectIntegrations)->map->lender->unique())
            ->get();

        return collect($supportedDirectIntegrations)
            ->mapToGroups(fn ($integration) => [$integration->lender->value => $integration->feature])
            ->map(fn ($features, $lender) => new self(
                name: $lenders->firstWhere('slug', $lender)->name ?? '',
                slug: LenderSlug::from($lender),
                supportsConsumerSecured: $features->contains(LenderFeature::ConsumerSecured),
                supportsConsumerUnsecured: $features->contains(LenderFeature::ConsumerUnsecured),
                supportsCommercialSecured: $features->contains(LenderFeature::CommercialSecured),
                supportsCommercialUnsecured: $features->contains(LenderFeature::CommercialUnsecured),
            ))
            ->values()
            ->all();
    }
}
