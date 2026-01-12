<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Http\Requests\SaveNoteRequest;
use App\Models\Application\Note;
use App\Models\Crm\Individual;

class UpdateNoteController
{
    public function __invoke(
        Individual $individual,
        Note $note,
        SaveNoteRequest $request,
    ) {
        $note->forceFill([
            'html_content' => $request->input('content'),
            'subject' => $request->input('subject'),
            'updated_by_id' => $request->authenticatedUser()->id,
        ])->save();

        return response()->noContent();
    }
}
