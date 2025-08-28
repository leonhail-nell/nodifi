<?php

declare(strict_types=1);

namespace App\Equifax\Requests;

use App\Equifax\Enums\CollateralClass;
use App\Equifax\Enums\SerialNumberType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PpsrFormRequest extends FormRequest
{
    public function rules()
    {
        return [
            'searchTerm' => [
                'required',
                'string',
            ],
            'numberType' => [
                'required',
                Rule::enum(SerialNumberType::class),
            ],
            'collateralClass' => [
                'required',
                Rule::enum(CollateralClass::class),
            ],
        ];
    }

    public function description(): string
    {
        return vsprintf('Serial: %s, %s, %s', [
            $this->collateralClass,
            $this->numberType,
            $this->searchTerm,
        ]);
    }
}
