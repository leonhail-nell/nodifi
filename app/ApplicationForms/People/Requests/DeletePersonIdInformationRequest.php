<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Requests;

use App\ApplicationForms\Enums\IdInformationType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class DeletePersonIdInformationRequest extends FormRequest
{
    public function rules()
    {
        return [
            'idType' => [
                'required',
                Rule::enum(IdInformationType::class),
            ],
        ];
    }
}
