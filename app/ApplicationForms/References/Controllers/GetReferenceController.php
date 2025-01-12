<?php

declare(strict_types=1);

namespace App\ApplicationForms\References\Controllers;

use App\ApplicationForms\References\Data\Responses\ReferenceData;
use App\Models\Application\Application;
use App\Models\Application\Reference;

class GetReferenceController
{
    public function __invoke(Application $application, Reference $reference)
    {
        return ReferenceData::fromReference($reference);
    }
}
