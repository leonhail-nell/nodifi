<?php

declare(strict_types=1);

namespace App\SMS\Requests;

use App\Http\Requests\Concerns\Paginatable;
use App\Http\Requests\Contracts\HasPagination;
use Illuminate\Foundation\Http\FormRequest;

class GetTemplateRequest extends FormRequest implements HasPagination
{
    use Paginatable;

    public function rules()
    {
        return [
            'peopleId' => 'string',
        ];
    }
}
