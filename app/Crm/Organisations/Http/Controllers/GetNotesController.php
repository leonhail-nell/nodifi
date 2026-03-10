<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Data\Responses\NoteData;
use App\Crm\Http\Requests\GetNotesRequest;
use App\Models\Crm\Organisation;
use Spatie\LaravelData\PaginatedDataCollection;

class GetNotesController
{
    public function __invoke(
        Organisation $organisation,
        GetNotesRequest $request,
    ) {
        return NoteData::collect(
            $organisation->notes()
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
