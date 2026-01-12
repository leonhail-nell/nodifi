<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Organisations\Http\Requests\SaveNoteRequest;
use App\Models\Application\Note;
use App\Models\Crm\Organisation;

class CreateNoteController
{
    public function __invoke(
        Organisation $organisation,
        SaveNoteRequest $request,
    ) {
        Note::forceCreate([
            'html_content' => $request->input('content'),
            'subject' => $request->input('subject'),
            'created_by_id' => $request->authenticatedUser()->id,
            'updated_by_id' => $request->authenticatedUser()->id,
            'organisation_id' => $organisation->id,
            'public' => false,
        ]);

        return response()->noContent();
    }
}
