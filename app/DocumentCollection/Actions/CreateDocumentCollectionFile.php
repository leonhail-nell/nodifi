<?php

declare(strict_types=1);

namespace App\DocumentCollection\Actions;

use App\DocumentCollection\Enums\DocumentType;
use App\DocumentCollection\Jobs\UploadDocumentCollectionFileToBox;
use App\DocumentCollection\Notifications\DocumentsReceived;
use App\Models\Application\DocumentCollectionFile;
use App\Models\Application\DocumentCollectionRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;

class CreateDocumentCollectionFile
{
    public function __invoke(
        DocumentCollectionRequest $documentCollectionRequest,
        UploadedFile $uploadedFile,
        DocumentType $type,
        ?string $name = null,
        ?string $personId = null,
        ?string $businessId = null,
    ): DocumentCollectionFile {
        $file = DocumentCollectionFile::create([
            'document_collection_request_id' => $documentCollectionRequest->id,
            'type' => $type,
            'custom_name' => $type === DocumentType::Custom && filled($name) ? $name : '',
            'person_id' => $personId,
            'business_id' => is_null($personId) ? $businessId : null,
        ]);

        $file->storeFile($uploadedFile);

        UploadDocumentCollectionFileToBox::dispatch($file);

        // We aquire an atomic lock here as we only want to send one email
        // even when this endpoint is hit multiple times simultaneously.
        Cache::lock($documentCollectionRequest->atomicLockKey(), 10)->get(function () use ($documentCollectionRequest) {
            if ($documentCollectionRequest->shouldNotifyOwnerOfNewUploads()) {
                $documentCollectionRequest
                    ->application
                    ->owner
                    ?->notify(new DocumentsReceived($documentCollectionRequest));
            }
        });

        return $file;
    }
}
