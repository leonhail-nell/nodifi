<?php

declare(strict_types=1);

namespace App\DocumentCollection\Http\Controllers;

use App\DocumentCollection\Http\Requests\UploadDocumentRequest;

class UploadDocumentController
{
    public function __invoke(
        UploadDocumentRequest $request,
    ) {
        return response()->noContent();
    }
}
