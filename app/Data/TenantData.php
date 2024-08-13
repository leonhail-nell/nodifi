<?php

namespace App\Data;

use App\Tenant;
use Illuminate\Support\Str;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class TenantData extends Data
{
    public string $nodifiDataUrl;

    public function __construct(
        public string $id,
        public string $name,
        public string $subdomain,
        public string $nodifiCloudUrl,
        public ThemeData $theme,
        public FeatureData $features,
    ) {
        $this->nodifiDataUrl = $this->nodifiDataUrl();
    }

    public static function fromTenant(Tenant $tenant): TenantData
    {
        return new self(
            $tenant->id,
            $tenant->name ?: 'app',
            Str::of($tenant->domains->pluck('domain')->first() ?: '')->before('.'),
            getNodifiCloudUrl(),
            ThemeData::from($tenant),
            FeatureData::fromConfig(),
        );
    }

    private function nodifiDataUrl(): string
    {
        $protocol = config('app.nodifi_cloud_protocol');
        $subDomain = getCurrentTenantSubDomain();
        $domains = collect(config('tenancy.central_domains'))->map(fn ($domain) => "{$protocol}://{$subDomain}.{$domain}");

        return $domains->doesntContain(request()->root()) ? getNodifiDataUrl() : request()->root();
    }
}
