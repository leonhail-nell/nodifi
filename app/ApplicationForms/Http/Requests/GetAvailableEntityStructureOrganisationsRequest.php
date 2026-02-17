<?php

declare(strict_types=1);

namespace App\ApplicationForms\Http\Requests;

use App\Models\Application\Part;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class GetAvailableEntityStructureOrganisationsRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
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
            'name' => [
                'nullable',
                'string',
                'max:255',
            ],
            'abn' => [
                'nullable',
                'string',
                'max:255',
            ],
            'acn' => [
                'nullable',
                'string',
                'max:255',
            ],
            'kindId' => [
                'nullable',
                'string',
            ],
        ];
    }
}
