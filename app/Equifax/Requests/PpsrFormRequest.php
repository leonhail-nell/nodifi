<?php

declare(strict_types=1);

namespace App\Equifax\Requests;

use App\Equifax\Enums\CollateralClass;
use App\Equifax\Enums\SearchMethod;
use App\Equifax\Enums\SerialNumberType;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PpsrFormRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return [
            'validateVIN' => [
                Rule::requiredIf($this->isSerialNumberReport()),
                'boolean',
            ],
            'searchTerm' => [
                'required',
                'string',
                Rule::when($this->isSerialNumberReport() && $this->boolean('validateVIN') === true,
                    ['min:17', 'max:17'],
                    ['min:5', 'max:50']
                ),
                Rule::when($this->isRegistrationNumberReport(),
                    ['min:15', 'max:20']
                ),
            ],
            'numberType' => [
                Rule::requiredIf($this->isSerialNumberReport()),
                Rule::enum(SerialNumberType::class),
            ],
            'searchMethod' => [
                'required',
                Rule::enum(SearchMethod::class),
            ],
            'collateralClass' => [
                Rule::requiredIf($this->isSerialNumberReport()),
                Rule::enum(CollateralClass::class),
            ],
        ];
    }

    private function isRegistrationNumberReport(): bool
    {
        return $this->enum('searchMethod', SearchMethod::class) === SearchMethod::RegistrationNumber;
    }

    private function isSerialNumberReport(): bool
    {
        return $this->enum('searchMethod', SearchMethod::class) === SearchMethod::SerialNumber;
    }

    public function description(): string
    {
        if ($this->isRegistrationNumberReport()) {
            return "Registration: {$this->searchTerm}";
        }

        return vsprintf('Serial: %s, %s, %s', [
            $this->collateralClass,
            $this->numberType,
            $this->searchTerm,
        ]);
    }
}
