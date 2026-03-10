<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Data\Responses;

use App\Data\Data;
use App\Equifax\Concerns\FormatsArray;
use App\Equifax\Enums\State;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class DocumentData extends Data
{
    use FormatsArray;

    public function __construct(
        public string $number,
        public ?Carbon $receivedDate,
        public string $formCode,
        public ?Carbon $processedDate,
        public ?Carbon $effectiveDate,
        #[DataCollectionOf(AdditionalDocumentData::class)]
        public DataCollection $additionalDocuments,
        public string $numberOfPages,
        public ?State $state,
        public string $status,
        public ?Carbon $lodgedDate,
    ) {}

    public static function fromArray(array $array): self
    {
        $additionalDocuments = Arr::get($array, 'ns7:additional-documents.ns7:additional-document') ?: [];

        return new self(
            number: Arr::get($array, '_attributes.document-number', ''),
            receivedDate: Carbon::make(Arr::get($array, 'ns7:received-date.ns7:date')),
            formCode: Arr::get($array, 'ns7:form-code', ''),
            processedDate: Carbon::make(Arr::get($array, 'ns7:processed-date.ns7:date')),
            effectiveDate: Carbon::make(Arr::get($array, 'ns7:effective-date.ns7:date')),
            additionalDocuments: AdditionalDocumentData::collect(collect(self::toInnerArrayItem($additionalDocuments))->map(
                fn ($document) => AdditionalDocumentData::fromArray($document)
            ), DataCollection::class),
            numberOfPages: Arr::get($array, 'ns7:number-of-pages', '0'),
            state: State::tryFromNull(Arr::get($array, 'ns7:state')),
            status: Arr::get($array, 'ns7:document-status', ''),
            lodgedDate: Carbon::make(Arr::get($array, 'ns7:lodged-date.ns7:date')),
        );
    }
}
