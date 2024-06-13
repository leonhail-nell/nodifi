<?php

declare(strict_types=1);

namespace App\SMS\Controllers;

use App\Models\Application\Application;
use App\SMS\Data\Responses\RecipientData;

class GetAvailableRecipientsController
{
    public function __invoke(
        Application $application,
    ) {
        return RecipientData::collection(
            $application
                ->people
                ->filter->mobile_phone
                ->values()
        );
    }
}
