<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\Models\Application\Application;

final readonly class GetApplicantsController
{
    public function __invoke(
        Application $application,
    ) {
        return $application->loan->childParts
            ->filter->isPeople()
            ->filter(fn ($part) => $part->isApplicant() || $part->isNonBorrowingSpouse())
            ->values()
            ->map(NodeData::fromPart(...));
    }
}
