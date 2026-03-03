<?php

declare(strict_types=1);

namespace App\ApplicationForms\Http\Requests;

use App\Enums\TrustType;
use App\Models\Application\Part;
use App\Nodifi\Enum\Kinds;
use App\Rules\AcceptedEnum;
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
            'entityName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'entityType' => [
                'nullable',
                new AcceptedEnum(Kinds\Business::class),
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
            'trustType' => [
                'nullable',
                Rule::enum(TrustType::class),
            ],
            'excludeRootBusinesses' => [
                'sometimes',
                'boolean',
            ],
            'parentPartId' => [
                'nullable',
                Rule::exists(Part::class, 'id')
                    ->where('application_id', $this->application?->id),
            ],
            'partKindId' => [
                'nullable',
                'string',
            ],
        ];
    }
}
