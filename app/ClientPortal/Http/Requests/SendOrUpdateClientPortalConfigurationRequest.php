<?php

declare(strict_types=1);

namespace App\ClientPortal\Http\Requests;

use App\BankStatements\Enums\RequestType;
use App\BankStatements\Enums\StatementPeriod;
use App\ClientPortal\Data\BankStatementInput;
use App\DocumentCollection\Data\Requests\SubjectData;
use App\DocumentCollection\Enums\DocumentType;
use App\DocumentCollection\Rules\Ruleset as DocsCollectionRuleset;
use App\Models\Application\Person;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Fluent;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

final class SendOrUpdateClientPortalConfigurationRequest extends FormRequest
{
    public function rules()
    {
        return [
            'personId' => [
                'required',
                Rule::exists(Person::class, 'id'),
            ],
            'factFindEnabled' => [
                'required',
                'boolean',
            ],
            'bankStatementRequests' => [
                'array',
            ],
            'bankStatementRequests.*.id' => [
                'string',
                'nullable',
            ],
            'bankStatementRequests.*.updateRevokeStatus' => [
                'required_with:bankStatementRequests.*.id',
                'boolean',
            ],
            'bankStatementRequests.*.statementPeriod' => [
                Rule::enum(StatementPeriod::class),
            ],
            'bankStatementRequests.*.subjects' => [
                'array',
                'min:1',
            ],
            'bankStatementRequests.*.subjects.*.id' => [
                'required',
                'string',
            ],
            'bankStatementRequests.*.subjects.*.type' => [
                'required',
                Rule::enum(RequestType::class),
            ],
            'documentCollectionEnabled' => [
                'required',
                'boolean',
            ],
            ...$this->documentCollectionRules(),
        ];
    }

    /**
     * @return \Illuminate\Support\Collection<int, \App\ClientPortal\Data\BankStatementInput>
     */
    public function bankStatementRequests(): Collection
    {
        return $this->collect('bankStatementRequests')
            ->map(BankStatementInput::fromArray(...));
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

    public function withValidator(Validator $validator): void
    {
        $this->requireFieldForCustomDocument($validator, 'individuals.*.requestedDocuments.*.name');
        $this->requireFieldForCustomDocument($validator, 'entities.*.requestedDocuments.*.name');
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

    protected function requireFieldForCustomDocument(Validator $validator, string $field): void
    {
        $validator->sometimes($field, [
            'required',
        ], fn (Fluent $_, Fluent $item) => $item->enum('type', DocumentType::class) === DocumentType::Custom);
    }

    private function documentCollectionRules(): array
    {
        if ($this->boolean('documentCollectionEnabled')) {
            return [
                ...DocsCollectionRuleset::subjects($this->application),
            ];
        }

        return [];
    }
}
