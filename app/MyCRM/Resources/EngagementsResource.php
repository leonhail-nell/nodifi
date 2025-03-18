<?php

declare(strict_types=1);

namespace App\MyCRM\Resources;

use App\MyCRM\Data\Engagements as Data;
use App\MyCRM\Requests\Engagements as Requests;
use App\MyCRM\Resource;

class EngagementsResource extends Resource
{
    public function createWithPerson(
        Data\CreateEngagementWithPersonData $data,
    ): Data\EngagementWithPersonCreatedData {
        return Data\EngagementWithPersonCreatedData::fromResponse(
            $this->send(new Requests\CreateEngagementWithPersonRequest($data))
        );
    }

    public function createWithEntity(
        Data\CreateEngagementWithEntityData $data,
    ): Data\EngagementWithEntityCreatedData {
        return Data\EngagementWithEntityCreatedData::fromResponse(
            $this->send(new Requests\CreateEngagementWithEntityRequest($data))
        );
    }

    public function updateCommercialDeal(
        int $engagementId,
        Data\CommercialDealDetailsData $data,
    ): bool {
        return $this->send(
            new Requests\UpdateCommercialDealDetailsRequest($engagementId, $data)
        )->successful();
    }
}
