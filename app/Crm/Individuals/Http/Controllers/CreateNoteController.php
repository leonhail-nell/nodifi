<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Http\Requests\SaveNoteRequest;
use App\Models\Crm\Individual;

class CreateNoteController
{
    public function __invoke(
        Individual $individual,
        SaveNoteRequest $request,
    ) {
        $individual->notes()->forceCreate([
            'html_content' => $request->input('content'),
            'subject' => $request->input('subject'),
            'created_by_id' => $request->authenticatedUser()->id,
            'updated_by_id' => $request->authenticatedUser()->id,
            'public' => false,
        ]);

        return response()->noContent();
    }
}
