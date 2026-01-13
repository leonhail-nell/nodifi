<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Crm\Data\Responses\NoteData;
use App\Models\Application\Application;
use App\Models\Application\Note;

class GetNoteController
{
    public function __invoke(
        Application $application,
        Note $brokerNote,
    ) {
        return NoteData::fromNote($brokerNote);
    }
}
