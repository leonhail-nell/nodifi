<?php

declare(strict_types=1);

namespace App\Equifax\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EquifaxDownloadReportsCsvRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'dateFrom' => [
                'nullable',
                'date_format:Y-m-d',
                'before_or_equal:dateTo',
                'before_or_equal:today',
            ],
            'dateTo' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:dateFrom',
            ],
        ];
    }
}
