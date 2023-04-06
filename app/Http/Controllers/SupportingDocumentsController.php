<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Responses\SupportingDocuments;
use App\Models\Application\Application;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SupportingDocumentsController extends Controller
{
    public function __invoke(Request $request, Application $application): SupportingDocuments
    {
        abort_unless($application->accessible('update', $request->user()), Response::HTTP_FORBIDDEN);

        return new SupportingDocuments($application);
    }
}
