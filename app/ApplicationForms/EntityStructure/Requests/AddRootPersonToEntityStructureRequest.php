<?php

declare(strict_types=1);

namespace App\ApplicationForms\EntityStructure\Requests;

use App\ApplicationForms\Rules\Ruleset;
use Illuminate\Foundation\Http\FormRequest;

final class AddRootPersonToEntityStructureRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            ...Ruleset::entityStructurePerson($this->application, $this->authenticatedUser(), $this->input('applicableEntityType')),
            'purpose' => [
                'nullable',
                'string',
                'max:255',
            ],
        ];
    }
}
