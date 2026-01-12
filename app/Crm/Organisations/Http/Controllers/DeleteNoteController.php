<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Models\Application\Note;
use App\Models\Crm\Organisation;

class DeleteNoteController
{
    public function __invoke(
        Organisation $organisation,
        Note $note,
    ) {
        $note->delete();

        return response()->noContent();
    }
}
