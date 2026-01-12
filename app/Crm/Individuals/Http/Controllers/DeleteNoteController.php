<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Models\Application\Note;
use App\Models\Crm\Individual;

class DeleteNoteController
{
    public function __invoke(
        Individual $individual,
        Note $note,
    ) {
        $note->delete();

        return response()->noContent();
    }
}
