<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Models\Application\Application;
use App\Models\Application\Note;

class DeleteNoteController
{
    public function __invoke(
        Application $application,
        Note $brokerNote,
    ) {
        $brokerNote->delete();

        return response()->noContent();
    }
}
