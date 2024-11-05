<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Data\IndividualDetailsData;
use App\Models\Application\Application;
use App\Models\Application\Part;

class IndividualDetailsController
{
    public function __invoke(Application $application)
    {
        return $application
            ->loan
            ?->childParts
            ->filter
            ->isPeople()
            ->map(fn (?Part $part) => $part && $part->child
                ? IndividualDetailsData::fromPerson($part->child, $part)
                : null)
            ->filter()
            ->values()
            ->toArray() ?? [];
    }
}
