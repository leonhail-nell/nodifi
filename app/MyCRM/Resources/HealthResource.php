<?php

declare(strict_types=1);

namespace App\MyCRM\Resources;

use App\MyCRM\Data\Health as Data;
use App\MyCRM\Requests\Health as Requests;
use App\MyCRM\Resource;

class HealthResource extends Resource
{
    public function ping(): Data\PingData
    {
        return Data\PingData::fromResponse(
            $this->send(new Requests\PingRequest())
        );
    }

    public function authenticatedPing(): Data\PingData
    {
        return Data\PingData::fromResponse(
            $this->send(new Requests\AuthenticatedPingRequest())
        );
    }
}
