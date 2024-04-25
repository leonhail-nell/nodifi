<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Requests;

use App\Models\Application\Part;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetBusinessesRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return [
            'parentPartId' => [
                'nullable',
                Rule::exists(Part::class, 'id')->where('application_id', $this->application?->id),
            ],
        ];
    }
}
