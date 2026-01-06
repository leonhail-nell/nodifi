<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Requests;

use App\Models\Application\Part;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RemoveEntityStructureRelationshipRequest extends FormRequest
{
    public function rules()
    {
        return [
            'partId' => [
                'required',
                'string',
                Rule::exists(Part::class, 'id'),
            ],
        ];
    }
}
