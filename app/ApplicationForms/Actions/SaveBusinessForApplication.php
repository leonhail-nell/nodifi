<?php

declare(strict_types=1);

namespace App\ApplicationForms\Actions;

use App\ApplicationForms\Data\Models\UpdateBusinessData;
use App\Models\Application\Application;
use App\Models\Application\Business;

class SaveBusinessForApplication
{
    public function __invoke(
        Application $application,
        UpdateBusinessData $businessData,
        ?Business $business = null,
    ): Business {
        $business = is_null($business)
            ? Business::create($businessData->toArray())
            : tap($business)->update($businessData->toArray());

        $business->application()->associate($application);

        if ($business->isPrimaryBusiness() && $business->kind_type) {
            $application->loan?->forceFill([
                'kind_id' => (string) $business->kind_type->toLoanKind(),
            ])->save();
        }

        return tap($business)->save();
    }
}
