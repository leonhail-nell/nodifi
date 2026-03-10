<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Data\Applications\ApplicationStatusData;
use App\Nodifi\Enum\Values\ApplicationStatus;

class ApplicationStatusController
{
    public function __invoke(
    ) {
        return ApplicationStatusData::collect(ApplicationStatus::toValues());
    }
}
