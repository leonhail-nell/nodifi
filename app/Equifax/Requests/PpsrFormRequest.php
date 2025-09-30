<?php

declare(strict_types=1);

namespace App\Equifax\Requests;

use App\Equifax\Enums\CollateralClass;
use App\Equifax\Enums\SerialNumberType;
use App\Models\Application\Purchase;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PpsrFormRequest extends FormRequest
{
    public function rules()
    {
        return [
            'purchaseId' => [
                'sometimes',
                'string',
                function ($attribute, $value, $fail) {
                    if (is_null($this->application)) {
                        return;
                    }

                    Purchase::where('id', $value)
                        ->where('application_id', $this->route('application')?->id) // @phpstan-ignore-line
                        ->exists() ?: $fail('You must pass a purchase ID that belongs to the application.');
                },
            ],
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

    public function purchase(): Purchase
    {
        return Purchase::findOrFail($this->string('purchaseId')->toString());
    }
}
