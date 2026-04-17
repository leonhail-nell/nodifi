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
        $authenticatedUser = $this->authenticatedUser();
        $brokerGroup = $this->application->groupOrFail();
        $isNewCrmUser = $brokerGroup->can_access_new_crm;

        $requireNames = $isNewCrmUser
            && ! $authenticatedUser->isCustomerPortalUser()
            && ! $this->boolean('selectExisting');

        return [
            ...Ruleset::person('personalDetails.', $requireNames),
            'partKind' => [
                'required',
                Rule::in(
                    $this->application->isCommercial()
                        ? [Part::applicant()->value]
                        : [Part::applicant()->value, Part::nonBorrowingSpouse()->value]
                ),
            ],
            'selectExisting' => [
                'boolean',
            ],
            'existingContact' => [
                Rule::when($this->selectExisting, [
                    'nullable',
                    'required_without:existingIndividual',
                    'prohibits:existingIndividual',
                    Rule::exists(Person::class, 'id'),
                ]),
            ],
            'existingIndividual' => [
                Rule::when($this->selectExisting && $isNewCrmUser, [
                    'nullable',
                    'required_without:existingContact',
                    'prohibits:existingContact',
                    Rule::exists(Individual::class, 'id')
                        ->where('owning_broker_group_id', $brokerGroup->id),
                ]),
                Rule::when($this->selectExisting && ! $isNewCrmUser, [
                    'prohibited',
                ]),
            ],
        ];
    }
}
