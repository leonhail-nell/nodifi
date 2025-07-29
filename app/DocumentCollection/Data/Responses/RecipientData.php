<?php

declare(strict_types=1);

namespace App\DocumentCollection\Data\Responses;

use App\Data\Data;
use App\Models\Application\Person;
use App\Values\AustralianPhoneNumber;
use Illuminate\Support\Collection;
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
        /** @var \App\DocumentCollection\Data\Responses\ExistingRequestData[] $existingRequests */
        public array $existingRequests,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new self(
            id: $person->id,
            name: $person->display_name,
            phone: AustralianPhoneNumber::make($person->mobile_phone ?: '')->formatted(),
            email: $person->email ?: '',
            hasRequestsViaEmail: $person
                ->documentCollectionRequests
                ->reject->via_phone
                ->reject->is_void
                ->isNotEmpty(),
            hasRequestsViaPhone: $person
                ->documentCollectionRequests
                ->filter->via_phone
                ->reject->is_void
                ->isNotEmpty(),
            existingRequests: $person
                ->documentCollectionRequests
                ->reject->is_void
                ->map(ExistingRequestData::fromDocumentCollectionRequest(...))
                ->values()
                ->all(),
        );
    }

    public static function fromNameAndRequests(string $name, Collection $requests): self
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
            hasRequestsViaEmail: $requests
                ->reject->via_phone
                ->reject->is_void
                ->isNotEmpty(),
            hasRequestsViaPhone: $requests
                ->filter->via_phone
                ->reject->is_void
                ->isNotEmpty(),
            existingRequests: $requests
                ->reject->is_void
                ->map(ExistingRequestData::fromDocumentCollectionRequest(...))
                ->values()
                ->all(),
        );
    }
}
