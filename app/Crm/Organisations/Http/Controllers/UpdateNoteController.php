<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Organisations\Http\Requests\SaveNoteRequest;
use App\Models\Application\Note;
use App\Models\Crm\Organisation;

class UpdateNoteController
{
    public function __invoke(
        Organisation $organisation,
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
