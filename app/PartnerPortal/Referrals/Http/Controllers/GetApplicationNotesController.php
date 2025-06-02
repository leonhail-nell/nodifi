<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\PartnerPortal\Referrals\Data\Responses\ApplicationNoteData;
use App\PartnerPortal\Referrals\Http\Requests\GetApplicationNotesRequest;

class GetApplicationNotesController extends Controller
{
    public function __invoke(GetApplicationNotesRequest $request, Application $application)
    {
        return ApplicationNoteData::collection(
            $application->brokerNotes()
                ->with('createdBy')
                ->orderByDesc('created_at')
                ->paginate(
                    perPage: $request->rowsPerPage(),
                    page: $request->page()
                )
        );
    }
}
