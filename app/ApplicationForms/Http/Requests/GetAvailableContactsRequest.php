<?php

declare(strict_types=1);

namespace App\ApplicationForms\Http\Requests;

use App\Models\Application\Part;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class GetAvailableContactsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'firstName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'lastName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'middleName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'email' => [
                'nullable',
                'string',
                'max:255',
            ],
            'phone' => [
                'nullable',
                'string',
                'max:255',
            ],
            'parentPartId' => [
                'nullable',
                'required_with:partKindId',
                Rule::exists(Part::class, 'id')
                    ->where('application_id', $this->application?->id),
            ],
            'partKindId' => [
                'nullable',
                'required_with:parentPartId',
                'string',
            ],
        ];
    }
}
