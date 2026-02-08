<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Requests;

use App\ApplicationForms\Rules\Ruleset;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Nodifi\Enum\Kinds\Part;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreatePersonRequest extends FormRequest
{
    public function rules()
    {
        $isNewCrmUser = $this->authenticatedUser()->defaultGroupOrFail()->can_access_new_crm;

        return [
            ...Ruleset::person('personalDetails.'),
            'partKind' => [
                'required',
                Rule::in([
                    Part::applicant()->value,
                    Part::nonBorrowingSpouse()->value,
                ]),
            ],
            'selectExisting' => [
                'boolean',
            ],
            'existingContact' => [
                Rule::prohibitedIf(fn () => $this->has('existingIndividual')),
                Rule::requiredIf(fn () => $this->boolean('selectExisting') && $this->missing('existingIndividual')),
                Rule::exists(Person::class, 'id'),
            ],
            'duplicateChecked' => [
                'boolean',
            ],
            'existingIndividual' => [
                Rule::prohibitedIf(fn () => $this->has('existingContact') || ! $isNewCrmUser),
                Rule::requiredIf(fn () => $isNewCrmUser && $this->boolean('selectExisting') && $this->missing('existingContact')),
                Rule::exists(Individual::class, 'id')
                    ->where('owning_broker_group_id', $this->authenticatedUser()->defaultGroupOrFail()->id),
            ],
        ];
    }
}
