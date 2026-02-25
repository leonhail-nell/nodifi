<?php

declare(strict_types=1);

namespace App\ApplicationForms\EntityStructure\Requests;

use App\ApplicationForms\Rules\Ruleset;
use Illuminate\Foundation\Http\FormRequest;

final class AddBusinessSpvOrGuarantorToEntityStructureRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            ...Ruleset::entityStructureBusiness(
                $this->application,
                $this->authenticatedUser(),
                $this->input('organisationType'),
            ),
            'purpose' => [
                'nullable',
                'string',
                'max:255',
            ],
        ];
    }
}
