<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Data\Responses\NoteData;
use App\Models\Application\Note;
use App\Models\Crm\Organisation;

class GetNoteController
{
    public function __invoke(
        Organisation $organisation,
        Note $note,
    ) {
        return NoteData::fromNote($note);
    }
}
