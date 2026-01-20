<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Http\Requests\SaveNoteRequest;
use App\Models\Crm\Organisation;

class CreateNoteController
{
    public function __invoke(
        Organisation $organisation,
        SaveNoteRequest $request,
    ) {
        $organisation->notes()->forceCreate([
            'html_content' => $request->input('content'),
            'subject' => $request->input('subject'),
            'created_by_id' => $request->authenticatedUser()->id,
            'updated_by_id' => $request->authenticatedUser()->id,
            'public' => false,
        ]);

        return response()->noContent();
    }
}
