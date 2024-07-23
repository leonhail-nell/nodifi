<?php

declare(strict_types=1);

namespace App\MyCRM\Resources;

use App\MyCRM\Data\CreditLicense;
use App\MyCRM\Requests\GetCreditLicenseRequest;

class CreditLicenseResource extends BaseResource
{
    public function get(int $id): CreditLicense
    {
        return $this->connector->send(GetCreditLicenseRequest::make($id))->dto();
    }
}
