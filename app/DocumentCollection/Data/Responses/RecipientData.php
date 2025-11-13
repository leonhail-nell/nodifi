<?php

declare(strict_types=1);

namespace App\DocumentCollection\Data\Responses;

use App\Data\Data;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\Person;
use App\Values\AustralianPhoneNumber;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class RecipientData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public string $phone,
        public string $email,
        public bool $hasRequestsViaEmail,
        public bool $hasRequestsViaPhone,
        public ?ExistingRequestData $existingRequest,
    ) {}

    public static function fromPerson(Person $person): self
    {
        $existingRequest = $person->active_document_collection_request;

        return new self(
            id: $person->id,
            name: $person->display_name,
            phone: AustralianPhoneNumber::make($person->mobile_phone ?: '')->formatted(),
            email: $person->email ?: '',
            hasRequestsViaEmail: filled($existingRequest) && ! $existingRequest->via_phone,
            hasRequestsViaPhone: filled($existingRequest) && $existingRequest->via_phone,
            existingRequest: filled($existingRequest)
                ? ExistingRequestData::fromDocumentCollectionRequest($existingRequest)
                : null,
        );
    }

    public static function fromNameAndRequest(string $name, ?DocumentCollectionRequest $documentCollectionRequest = null): self
    {
        $isEmail = filter_var($name, FILTER_VALIDATE_EMAIL);

        return new self(
            id: $name,
            name: $name,
            phone: $isEmail
                ? ''
                : AustralianPhoneNumber::make($name)->formatted(),
            email: $isEmail
                ? $name
                : '',
            hasRequestsViaEmail: filled($documentCollectionRequest) && ! $documentCollectionRequest->via_phone,
            hasRequestsViaPhone: filled($documentCollectionRequest) && $documentCollectionRequest->via_phone,
            existingRequest: filled($documentCollectionRequest)
                ? ExistingRequestData::fromDocumentCollectionRequest($documentCollectionRequest)
                : null,
        );
    }
}
