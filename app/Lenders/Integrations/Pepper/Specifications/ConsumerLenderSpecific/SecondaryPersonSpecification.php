<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Specifications\ConsumerLenderSpecific;

use App\Enums\TermSlug;
use App\Lenders\Integrations\Pepper\Support as Pepper;
use App\Models\Application\Person;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use App\Nodifi\Support\Specifications\ValidatorSpecification;

class SecondaryPersonSpecification extends ValidatorSpecification
{
    public function __construct(private Person $person) {}

    public function rules(): array
    {
        $pepperPerson = new Pepper\Person($this->person);

        return [
            'Residency Status' => [
                $pepperPerson->requiresResidencyStatus() ? 'required' : 'nullable',
            ],
            'Privacy Declaration' => [
                'required',
                'accepted',
            ],
        ];
    }

    public function data(): array
    {
        return [
            'Residency Status' => $this->person->lender_pepper_residency,
            'Privacy Declaration' => $this
                ->person
                ->commitments
                ->contains->hasTerm(TermSlug::PepperPrivacy001),
        ];
    }

    public function messages(): array
    {
        return [
            'Residency Status' => [
                'required' => "The :attribute for {$this->person->display_name} is required.",
            ],
            'Privacy Declaration' => [
                'accepted' => "The :attribute for {$this->person->display_name} must be accepted.",
            ],
        ];
    }

    public function transform(SpecificationMessage $message, string $field, string $errorName, string $errorMessage): SpecificationMessage
    {
        return $message->model($this->person);
    }
}
