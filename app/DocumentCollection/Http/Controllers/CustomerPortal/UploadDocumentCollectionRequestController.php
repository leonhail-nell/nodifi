<?php

declare(strict_types=1);

namespace App\DocumentCollection\Http\Controllers\CustomerPortal;

use App\DocumentCollection\Actions\AcceptDocumentCollectionTerms;
use App\DocumentCollection\Actions\CreateDocumentCollectionFile;
use App\DocumentCollection\Enums\DocumentType;
use App\DocumentCollection\Http\Requests\UploadDocumentRequest;
use App\Models\Application\Application;
use App\Models\Application\DocumentCollectionRequest;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\UploadedFile;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final readonly class UploadDocumentCollectionRequestController
{
    public function __invoke(
        UploadDocumentRequest $request,
        Application $application,
        DocumentCollectionRequest $documentCollectionRequest,
        CreateDocumentCollectionFile $createDocumentCollectionFile,
        AcceptDocumentCollectionTerms $acceptDocumentCollectionTerms,
    ) {
        $person = $application->findPersonByCustomerUser($request->authenticatedUser());

        if (
            is_null($person)
            || (string) $person->id !== $documentCollectionRequest->recipient_id
            || ! $documentCollectionRequest->is_enabled_in_client_portal
        ) {
            throw new AuthorizationException();
        }

        /** @var UploadedFile $file */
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
