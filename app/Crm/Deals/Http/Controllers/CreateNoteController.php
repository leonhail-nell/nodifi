<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Crm\Http\Requests\SaveNoteRequest;
use App\Models\Application\Application;

class CreateNoteController
{
    public function __invoke(
        Application $application,
        SaveNoteRequest $request,
    ) {
        $application->brokerNotes()->forceCreate([
            'html_content' => $request->input('content'),
            'subject' => $request->input('subject'),
            'created_by_id' => $request->authenticatedUser()->id,
            'updated_by_id' => $request->authenticatedUser()->id,
        ]);

        return response()->noContent();
    }
}
