<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Crm\Data\Responses\NoteData;
use App\Crm\Http\Requests\GetNotesRequest;
use App\Models\Application\Application;
use App\Models\Application\Note;

class GetNotesController
{
    public function __invoke(
        Application $application,
        GetNotesRequest $request,
    ) {
        return NoteData::collection(Note::query()
            ->where('application_id', $application->id)
            ->orderByDesc('updated_at')
            ->paginate(
                perPage: $request->rowsPerPage(),
                page: $request->page(),
            )
        );
    }
}
