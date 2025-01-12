<?php

declare(strict_types=1);

namespace App\Equifax\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ShowEquifaxReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('view', $this->equifax);
    }

    public function rules(): array
    {
        return [];
    }
}
