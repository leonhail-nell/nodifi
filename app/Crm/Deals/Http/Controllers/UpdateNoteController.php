<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Crm\Http\Requests\SaveNoteRequest;
use App\Models\Application\Application;
use App\Models\Application\Note;

class UpdateNoteController
{
    public function __invoke(
        Application $application,
        Note $brokerNote,
        SaveNoteRequest $request,
    ) {
        $brokerNote->forceFill([
            'html_content' => $request->input('content'),
            'subject' => $request->input('subject'),
            'updated_by_id' => $request->authenticatedUser()->id,
        ])->save();

        return response()->noContent();
    }
}
