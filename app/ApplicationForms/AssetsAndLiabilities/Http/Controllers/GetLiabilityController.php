<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Controllers;

use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\LiabilityFormData;
use App\Models\Application\Application;
use App\Models\Application\Liability;

class GetLiabilityController
{
    public function __invoke(
        Application $application,
        Liability $liability,
    ) {
        return LiabilityFormData::fromLiability($liability);
    }
}
