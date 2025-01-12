<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Requests;

use App\Data\CreditPapers\CreditPaperReportData;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCreditPaperRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => [
                'nullable',
                'string',
            ],
            'reportData' => [
                'required',
                'array',
            ],
        ];
    }

    protected function passedValidation(): void
    {
        CreditPaperReportData::validate($this->input('reportData'));
    }
}
