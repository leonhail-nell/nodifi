<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Data\Responses\NoteData;
use App\Crm\Http\Requests\GetNotesRequest;
use App\Models\Crm\Individual;
use Spatie\LaravelData\PaginatedDataCollection;

class GetNotesController
{
    public function __invoke(
        Individual $individual,
        GetNotesRequest $request,
    ) {
        return NoteData::collect(
            $individual->notes()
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
