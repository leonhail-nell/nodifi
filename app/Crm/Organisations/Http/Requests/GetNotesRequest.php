<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Requests;

use App\Http\Requests\Concerns\Paginatable;
use Illuminate\Foundation\Http\FormRequest;

class GetNotesRequest extends FormRequest
{
    use Paginatable;

    public function rules(): array
    {
        return [
            ...$this->paginationRules(),
        ];
    }
}
