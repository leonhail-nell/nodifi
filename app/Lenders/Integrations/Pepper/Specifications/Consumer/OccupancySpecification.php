<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Specifications\Consumer;

use App\Models\Application\Occupancy;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\State;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use App\Nodifi\Support\Specifications\ValidatorSpecification;
use App\Rules\AcceptedEnum;
use Illuminate\Support\Facades\Date;

class OccupancySpecification extends ValidatorSpecification
{
    public function __construct(
        private Occupancy $occupancy,
    ) {}

    public function rules(): array
    {
        return [
            'Street Number' => [
                'required',
                'string',
                'regex:/^[^|]*$/',
                'max:30',
            ],
            'Street Name' => [
                'required',
                'string',
                'regex:/^[^|]*$/',
                'max:30',
            ],
            'Street Type' => [
                'required',
                'string',
                'regex:/^[^|]*$/',
                'max:30',
            ],
            'State' => [
                'required',
                'string',
                new AcceptedEnum(State::class),
            ],
            'Postcode' => [
                'required',
                'string',
                'regex:/^[^|]*$/',
                'max:10',
            ],
            'Start Date' => [
                'required',
            ],
            'End Date' => [
                'required',
            ],
            'Term in Months' => [
                'required',
                'integer',
                'min:0',
                'max:1200',
            ],
            'Situation' => [
                'required',
                'string',
                new AcceptedEnum(ResidentialSituation::class),
            ],
            'Current Address' => [
                'accepted',
            ],
        ];
    }

    public function data(): array
    {
        return [
            'Street Number' => $this->occupancy->address?->street_number,
            'Street Name' => $this->occupancy->address?->street_name,
            'Street Type' => $this->occupancy->address?->street_type,
            'State' => $this->occupancy->address?->state,
            'Postcode' => $this->occupancy->address?->postcode,
            'Start Date' => $this->occupancy->start_date,
            'End Date' => $this->occupancy->end_date ?: Date::now(),
            'Term in Months' => $this->occupancy->duration_in_months,
            'Situation' => $this->occupancy->residential_situation,
            'Current Address' => $this->occupancy->isPrevious() || $this->occupancy->duration->months > 1,
        ];
    }

    public function messages(): array
    {
        return [
            'Street Number' => [
                'regex' => 'The :attribute cannot contain the "|" character.',
            ],
            'Street Name' => [
                'regex' => 'The :attribute cannot contain the "|" character.',
            ],
            'Street Type' => [
                'regex' => 'The :attribute cannot contain the "|" character.',
            ],
            'Postcode' => [
                'regex' => 'The :attribute cannot contain the "|" character.',
            ],
            'Current Address' => [
                'accepted' => 'Current address for applicant is less than 1 month.',
            ],
            'Term in Months' => [
                'max' => 'The occupancy\'s duration cannot exceed 1,200 months.',
            ],
        ];
    }

    public function transform(
        SpecificationMessage $message,
        string $field,
        string $errorName,
        string $errorMessage,
    ): SpecificationMessage {
        $name = vsprintf('%s Address', [
            $this->occupancy->occupancy_situation ?: 'Unknown',
        ]);

        return $message
            ->model($this->occupancy)
            ->name("{$message->name} ({$name})", $message->message);
    }
}
