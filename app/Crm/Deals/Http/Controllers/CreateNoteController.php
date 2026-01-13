<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Crm\Http\Requests\SaveNoteRequest;
use App\Models\Application\Application;
use App\Models\Application\Note;

class CreateNoteController
{
    public function __invoke(
        Application $application,
        SaveNoteRequest $request,
    ) {
        Note::forceCreate([
            'html_content' => $request->input('content'),
            'subject' => $request->input('subject'),
            'created_by_id' => $request->authenticatedUser()->id,
            'updated_by_id' => $request->authenticatedUser()->id,
            'application_id' => $application->id,
        ]);

        return response()->noContent();
    }
}
