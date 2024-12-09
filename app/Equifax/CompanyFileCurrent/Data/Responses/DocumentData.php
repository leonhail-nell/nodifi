<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Data\Responses;

use App\Equifax\Data\EquifaxResponseData;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

class DocumentData extends EquifaxResponseData
{
    public function __construct(
        public string $number,
        public ?Carbon $receivedDate,
        public string $formCode,
        public ?Carbon $processedDate,
        public ?Carbon $effectiveDate,
        public ?string $additionalDocuments,
    ) {}

    public static function fromArray(array $array): self
    {
        return new self(
            number: Arr::get($array, '_attributes.document-number', ''),
            receivedDate: Carbon::make(Arr::get($array, 'ns7:received-date.ns7:date')),
            formCode: Arr::get($array, 'ns7:form-code', ''),
            processedDate: Carbon::make(Arr::get($array, 'ns7:processed-date.ns7:date')),
            effectiveDate: Carbon::make(Arr::get($array, 'ns7:effective-date.ns7:date')),
            additionalDocuments: Arr::get($array, 'ns7:additional-documents.ns7:additional-document.ns7:additional-description'),
        );
    }
}
