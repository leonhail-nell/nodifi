<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Data\Responses\ContactInformationData;
use App\Models\Application\Application;
use App\Nodifi\Support\PartTree\PartTree;
use Illuminate\Support\Collection;

final readonly class GetRecipientsController
{
    /**
     * @return Collection<array-key, ContactInformationData>
     */
    public function __invoke(
        Application $application,
    ): Collection {
        return PartTree::make($application)->people()
            ->map(ContactInformationData::fromPerson(...));
    }
}
