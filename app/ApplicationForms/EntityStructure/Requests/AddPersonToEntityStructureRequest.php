<?php

declare(strict_types=1);

namespace App\ApplicationForms\EntityStructure\Requests;

use App\ApplicationForms\Rules\Ruleset;
use App\Nodifi\Enum\Kinds;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;

final class AddPersonToEntityStructureRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            ...Ruleset::entityStructurePerson($this->application, $this->authenticatedUser(), $this->input('applicableEntityType')),
            'partKindId' => [
                'required',
                new AcceptedEnum(Kinds\Part::class),
            ],
        ];
    }
}
