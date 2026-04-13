<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Document;

use App\Actions\Documents\DocumentsForApplication;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use Illuminate\Http\Request;

class ListDocumentsController extends Controller
{
    public function __invoke(Request $request, DocumentsForApplication $documentsForApplication)
    {
        $application = Application::where('guid', $request->input('applicationGuid'))->firstOrFail();

        return $documentsForApplication($application, $request->user());
    }
}
