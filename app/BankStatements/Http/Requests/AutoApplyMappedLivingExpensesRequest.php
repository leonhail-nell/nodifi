<?php

declare(strict_types=1);

namespace App\BankStatements\Http\Requests;

use App\Models\Application\Person;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AutoApplyMappedLivingExpensesRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'personId' => [
                'nullable',
                'string',
                Rule::exists(Person::class, 'id')->where('application_id', $this->application->id),
            ],
        ];
    }
}
