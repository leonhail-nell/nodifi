<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Data\Responses\NoteData;
use App\Crm\Organisations\Http\Requests\GetNotesRequest;
use App\Models\Application\Note;
use App\Models\Crm\Organisation;

class GetNotesController
{
    public function __invoke(
        Organisation $organisation,
        GetNotesRequest $request,
    ) {
        return NoteData::collection(Note::query()
            ->where('organisation_id', $organisation->id)
            ->orderByDesc('updated_at')
            ->paginate(
                perPage: $request->rowsPerPage(),
                page: $request->page(),
            )
        );
    }
}
