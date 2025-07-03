<?php

declare(strict_types=1);

namespace App\BankStatements\Http\Requests;

use App\Models\Application\BankStatementRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetMappedLivingExpensesRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'bankStatementRequests' => [
                'nullable',
                'array',
            ],
            'bankStatementRequests.*' => [
                'string',
                Rule::exists(BankStatementRequest::class, 'id')->where('application_id', $this->application->id),
            ],
        ];
    }
}
