<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImportFinancialScorecardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'file' => [
                'required',
                'file',
                'max:20480',
                'mimes:pdf,jpg,jpeg,png',
            ],
        ];
    }
}
