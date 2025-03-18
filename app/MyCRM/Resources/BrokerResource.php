<?php

declare(strict_types=1);

namespace App\MyCRM\Resources;

use App\MyCRM\Data\Brokers as Data;
use App\MyCRM\Requests\Brokers as Requests;
use App\MyCRM\Resource;

class BrokerResource extends Resource
{
    public function license(int $brokerId): Data\BrokerLicenseData
    {
        return Data\BrokerLicenseData::fromResponse(
            $this->send(new Requests\GetBrokerLicenseRequest($brokerId))
        );
    }

    public function servicePlan(int $brokerOrgId): Data\ServicePlanData
    {
        return Data\ServicePlanData::fromResponse(
            $this->send(new Requests\GetBrokerServicePlanDetailsRequest($brokerOrgId))
        );
    }

    public function topLenders(int $brokerId): Data\TopLenderData
    {
        return Data\TopLenderData::fromResponse(
            $this->send(new Requests\GetBrokerTopLendersRequest($brokerId))
        );
    }
}
