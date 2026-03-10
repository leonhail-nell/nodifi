<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Crm\Data\Responses\NoteData;
use App\Crm\Http\Requests\GetNotesRequest;
use App\Models\Application\Application;
use Spatie\LaravelData\PaginatedDataCollection;

class GetNotesController
{
    public function __invoke(
        Application $application,
        GetNotesRequest $request,
    ) {
        return NoteData::collect(
            $application->brokerNotes()
                ->withoutScratchpad()
                ->orderByDesc('updated_at')
                ->paginate(
                    perPage: $request->rowsPerPage(),
                    page: $request->page(),
                ),
            PaginatedDataCollection::class
        );
    }
}
