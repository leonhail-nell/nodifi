<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Data\Responses\NoteData;
use App\Models\Application\Note;
use App\Models\Crm\Individual;

class GetNoteController
{
    public function __invoke(
        Individual $individual,
        Note $note,
    ) {
        return NoteData::fromNote($note);
    }
}
