<?php

declare(strict_types=1);

namespace App\DocumentCollection\Http\Requests;

use App\DocumentCollection\Data\Requests\SubjectData;
use App\DocumentCollection\Enums\DocumentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Fluent;
use Illuminate\Validation\Validator;

abstract class PersistDocumentCollectionRequestsRequest extends FormRequest
{
    public function withValidator(Validator $validator): void
    {
        $this->requireFieldForCustomDocument($validator, 'individuals.*.requestedDocuments.*.name');
        $this->requireFieldForCustomDocument($validator, 'individuals.*.requestedDocuments.*.description');
        $this->requireFieldForCustomDocument($validator, 'entities.*.requestedDocuments.*.name');
        $this->requireFieldForCustomDocument($validator, 'entities.*.requestedDocuments.*.description');
    }

    /**
     * @return \Illuminate\Support\Collection<\App\DocumentCollection\Data\Requests\SubjectData>
     */
    public function individuals(): Collection
    {
        return $this->subjects('individuals');
    }

    /**
     * @return \Illuminate\Support\Collection<\App\DocumentCollection\Data\Requests\SubjectData>
     */
    public function entities(): Collection
    {
        return $this->subjects('entities');
    }

    protected function requireFieldForCustomDocument(Validator $validator, string $field): void
    {
        $validator->sometimes($field, [
            'required',
        ], fn (Fluent $_, Fluent $item) => $item->enum('type', DocumentType::class) === DocumentType::Custom);
    }

    /**
     * @return \Illuminate\Support\Collection<\App\DocumentCollection\Data\Requests\SubjectData>
     */
    protected function subjects(string $key): Collection
    {
        return $this
            ->collect($key)
            ->map(SubjectData::fromPersistDocumentCollectionRequest(...))
            ->values();
    }
}
