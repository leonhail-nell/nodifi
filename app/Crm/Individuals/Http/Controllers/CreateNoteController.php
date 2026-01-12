<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Http\Requests\SaveNoteRequest;
use App\Models\Application\Note;
use App\Models\Crm\Individual;

class CreateNoteController
{
    public function __invoke(
        Individual $individual,
        SaveNoteRequest $request,
    ) {
        Note::forceCreate([
            'html_content' => $request->input('content'),
            'subject' => $request->input('subject'),
            'created_by_id' => $request->authenticatedUser()->id,
            'updated_by_id' => $request->authenticatedUser()->id,
            'individual_id' => $individual->id,
            'public' => false,
        ]);

        return response()->noContent();
    }
}
