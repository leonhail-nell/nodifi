<?php

declare(strict_types=1);

namespace App\Data;

use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class FeatureData extends Data
{
    public function __construct(
        public bool $brokerBible,
        public bool $serviceabilityCalculator,
        public bool $fillApplication,
        public bool $loginWithMyCrm,
        public bool $enablementV2,
        public bool $commercialEnablement,
        public bool $submitToLender,
    ) {}

    public static function fromConfig(): self
    {
        return new static(
            config('features.broker_bible.enabled', false),
            config('features.serviceability_calculator.enabled', false),
            config('features.fill_application.enabled', false),
            config('features.login_with_mycrm.enabled', true),
            config('features.enablementV2.enabled', false),
            config('features.commercialEnablement.enabled', false),
            config('features.submitToLender.enabled', false),
        );
    }
}
