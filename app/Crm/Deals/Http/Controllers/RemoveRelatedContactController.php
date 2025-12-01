<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Models\Application\Application;
use App\Models\Crm\RelatedContact;

final readonly class RemoveRelatedContactController
{
    public function __invoke(
        Application $application,
        RelatedContact $relatedContact,
    ) {
        $relatedContact->delete();

        return response()->noContent();
    }
}
