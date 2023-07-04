<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreKycApplicationRequest;
use App\Http\Resources\Application as ApplicationResource;
use App\Models\Application\Application;
use App\Models\Application\KycLookup;
use App\Nodifi\FillApplication\FillApplicationStrategy;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class KycApplicationController
{
    use AuthorizesRequests;

    private KycLookup $lookup;

    private StoreKycApplicationRequest $request;

    public function __invoke(KycLookup $lookup, StoreKycApplicationRequest $request): JsonResource
    {
        $this->lookup = $lookup;
        $this->request = $request;

        return ApplicationResource::make($this->fillApplication());
    }

    private function fillApplication(): Application
    {
        $strategy = tap($this->getStrategy())->fill();

        return tap($strategy->getApplication(), function (Application $application) {
            $application->wasRecentlyCreated = true;

            if ($this->request->user()->id !== $this->lookup->owner_id) {
                $this->associateRequestUser($application);
            }
        });
    }

    private function getStrategy(): FillApplicationStrategy
    {
        return FillApplicationStrategy::fromStrategy(
            FillApplicationStrategy::EXISTING_SIMPLE_KYC,
            Str::uuid()->toString(),
            [
                'kycLookup' => $this->lookup->guid,
                'group' => $this->request->integer('group', null),
            ]
        );
    }

    private function associateRequestUser(Application $application): void
    {
        if ($this->request->user()->userSetting->attach_to_users_on_applications_created === 1) {
            $application->users()->attach($this->request->user());
        }
    }
}
