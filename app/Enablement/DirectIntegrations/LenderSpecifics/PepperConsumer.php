<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\LenderSpecifics;

use App\Enablement\DirectIntegrations\Contracts\LenderSpecifics;
use App\Enablement\DirectIntegrations\Data\Responses\LenderSpecificFormData;
use App\Enablement\DirectIntegrations\Data\Responses\PepperConsumer\PepperConsumerData;
use App\Enablement\DirectIntegrations\Enums\LenderSpecificForm;
use App\Enablement\DirectIntegrations\Support\SupportedDirectIntegration;
use App\Enums\LenderFeature;
use App\Enums\LenderSlug;
use App\Lenders\Integrations\Pepper\Specifications\PepperConsumerLenderSpecificSpecification;
use App\Models\Application\Application;
use App\Nodifi\Support\Specifications\Contracts\Specification;
use Illuminate\Http\Request;

class PepperConsumer implements LenderSpecifics
{
    public function supports(SupportedDirectIntegration $integration): bool
    {
        return $integration->lender === LenderSlug::Pepper
            && $integration->feature === LenderFeature::ConsumerSecured;
    }

    public function form(): LenderSpecificForm
    {
        return LenderSpecificForm::PepperConsumer;
    }

    public function data(Application $application): LenderSpecificFormData
    {
        return PepperConsumerData::fromApplication($application);
    }

    public function rules(): array
    {
        return [];
    }

    public function specification(Application $application): ?Specification
    {
        return new PepperConsumerLenderSpecificSpecification($application);
    }

    public function save(
        Request $request,
        Application $application,
    ): void {
        // noop.
    }
}
