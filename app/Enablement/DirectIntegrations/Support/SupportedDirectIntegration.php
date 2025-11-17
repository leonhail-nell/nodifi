<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Support;

use App\Enums\LenderFeature;
use App\Enums\LenderSlug;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Pepper\Specifications\PepperConsumerSpecification;
use App\Models\Application\Application;
use App\Nodifi\Support\Specifications\Contracts\Specification;
use App\User;

class SupportedDirectIntegration
{
    public function __construct(
        public LenderSlug $lender,
        public LenderFeature $feature,
    ) {}

    public function isSupportedBy(Application $application): bool
    {
        if (is_null($lender = LenderSlug::fromApplication($application))) {
            return false;
        }

        if (is_null($feature = LenderFeature::fromApplication($application))) {
            return false;
        }

        return $this->lender === $lender && $this->feature === $feature;
    }

    public function specification(Application $application): ?Specification
    {
        return match ([$this->lender, $this->feature]) {
            [LenderSlug::Pepper, LenderFeature::ConsumerSecured] => new PepperConsumerSpecification($application),
            default => null,
        };
    }

    public function credentials(Application $application, ?User $user = null): ?Credentials
    {
        return match ($this->lender) {
            LenderSlug::Westpac,
            LenderSlug::Capital => Credentials::forApplicationAsUser($application, $user),
            default => Credentials::forApplication($application),
        };
    }
}
