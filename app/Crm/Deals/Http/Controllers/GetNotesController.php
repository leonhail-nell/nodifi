<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Crm\Data\Responses\NoteData;
use App\Crm\Http\Requests\GetNotesRequest;
use App\Models\Application\Application;

class GetNotesController
{
    public function __invoke(
        Application $application,
        GetNotesRequest $request,
    ) {
        return NoteData::collection(
            $application->brokerNotes()
                ->withoutScratchpad()
                ->orderByDesc('updated_at')
                ->paginate(
                    perPage: $request->rowsPerPage(),
                    page: $request->page(),
                )
        );
    }
}
