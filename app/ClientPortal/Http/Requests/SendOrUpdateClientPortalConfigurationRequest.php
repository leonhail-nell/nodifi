<?php

declare(strict_types=1);

namespace App\ClientPortal\Http\Requests;

use App\BankStatements\Enums\RequestType;
use App\BankStatements\Enums\StatementPeriod;
use App\ClientPortal\Data\BankStatementInput;
use App\Models\Application\Person;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class SendOrUpdateClientPortalConfigurationRequest extends FormRequest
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
}
