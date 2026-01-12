<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Data\Responses\NoteData;
use App\Crm\Http\Requests\GetNotesRequest;
use App\Models\Application\Note;
use App\Models\Crm\Individual;

class GetNotesController
{
    public function __invoke(
        Individual $individual,
        GetNotesRequest $request,
    ) {
        return NoteData::collection(Note::query()
            ->where('individual_id', $individual->id)
            ->orderByDesc('updated_at')
            ->paginate(
                perPage: $request->rowsPerPage(),
                page: $request->page(),
            )
        );
    }
}
