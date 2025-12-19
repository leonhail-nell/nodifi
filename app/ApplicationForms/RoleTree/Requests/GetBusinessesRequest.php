<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Requests;

use App\Models\Application\Part;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetBusinessesRequest extends FormRequest
{
    public function rules()
    {
        return [
            'parentPartId' => [
                'nullable',
                Rule::exists(Part::class, 'id')->where('application_id', $this->application?->id),
            ],
            'excludeRootBusinesses' => [
                'sometimes',
                'boolean',
            ],
        ];
    }
}
