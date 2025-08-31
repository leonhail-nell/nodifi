<?php

declare(strict_types=1);

namespace App\DocumentCollection\Http\Controllers;

use App\DocumentCollection\Actions\AcceptDocumentCollectionTerms;
use App\DocumentCollection\Actions\CreateDocumentCollectionFile;
use App\DocumentCollection\Enums\DocumentType;
use App\DocumentCollection\Http\Requests\UploadDocumentRequest;
use App\Models\Application\DocumentCollectionRequest;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class UploadDocumentController
{
    public function __invoke(
        string $hashId,
        UploadDocumentRequest $request,
        CreateDocumentCollectionFile $createDocumentCollectionFile,
        AcceptDocumentCollectionTerms $acceptDocumentCollectionTerms,
    ) {
        /** @var \App\Models\Application\DocumentCollectionRequest $documentCollectionRequest */
        $documentCollectionRequest = DocumentCollectionRequest::query()
            ->whereHashedId($hashId)
            ->firstOrFail();

        /** @var \Illuminate\Http\UploadedFile $file */
        $file = $request->file('file');

        throw_if(
            $documentCollectionRequest->is_void,
            new NotFoundHttpException(),
        );

        $acceptDocumentCollectionTerms(
            documentCollectionRequest: $documentCollectionRequest,
            isTermsAccepted: $request->boolean('isTermsAccepted'),
        );

        $createDocumentCollectionFile(
            documentCollectionRequest: $documentCollectionRequest,
            uploadedFile: $file,
            type: DocumentType::from($request->input('type')),
            name: $request->input('name'),
            personId: $request->input('personId'),
            businessId: $request->input('businessId'),
        );

        return response()->noContent();
    }
}
