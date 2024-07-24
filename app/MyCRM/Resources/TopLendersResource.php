<?php

declare(strict_types=1);

namespace App\MyCRM\Resources;

use App\MyCRM\Data\TopLenders;
use App\MyCRM\Requests\GetTopLendersRequest;

class TopLendersResource extends BaseResource
{
    public function get(int $brokerId): TopLenders
    {
        return $this->connector->send(GetTopLendersRequest::make($brokerId))->dto();
    }
}
