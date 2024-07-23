<?php

declare(strict_types=1);

namespace App\MyCRM\Resources;

use App\Models\Application\Application;
use App\MyCRM\Requests\CreateEntityAssetFinanceEngagement;
use App\MyCRM\Requests\CreateIndividualAssetFinanceEngagement;
use Saloon\Contracts\Response;

class EngagementResource extends BaseResource
{
    public function createIndividual(Application $application): Response
    {
        return $this->connector->send(CreateIndividualAssetFinanceEngagement::fromApplication($application));
    }

    public function createEntity(Application $application): Response
    {
        return $this->connector->send(CreateEntityAssetFinanceEngagement::fromApplication($application));
    }
}
