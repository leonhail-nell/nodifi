<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Http\Controllers;

use App\Enablement\ApplicationValidation\Data\Responses\MessageData;
use App\Enablement\DirectIntegrations\Contracts\LenderSpecifics;
use App\Enablement\DirectIntegrations\Data\Responses\LenderSpecificData;
use App\Models\Application\Application;
use App\Nodifi\Support\Specifications\Services\Specification;

class GetLenderSpecificDataController
{
    public function __invoke(
        Application $application,
        Specification $specification,
        LenderSpecifics $lenderSpecifics,
    ) {
        $spec = $lenderSpecifics->specification($application);

        $messages = filled($spec) ? $specification->run($spec)->messages() : [];

        return new LenderSpecificData(
            validation: array_map(MessageData::fromMessage(...), $messages),
            data: $lenderSpecifics->data($application),
        );
    }
}
