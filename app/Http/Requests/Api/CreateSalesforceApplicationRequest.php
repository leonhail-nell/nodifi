<?php

declare(strict_types=1);

namespace App\Http\Requests\Api;

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Nodifi\Enum\Kinds\Business;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\State;
use App\Rules\AcceptedEnum;
use App\Rules\AustralianPhone;
use App\Rules\MobilePhone;
use App\User;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CreateSalesforceApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var \App\User|null */
        $user = User::with([
            'groups' => fn ($query) => $query->where('id', $this->string('groupId')),
        ])->find($this->string('userId'));

        if (is_null($user)) {
            return false;
        }

        if (is_null($user->groups->first())) {
            return false;
        }

        return $this->user()?->can('create', [
            Application::class,
            $user,
            $user->groups->first(),
        ]) ?: false;
    }

    public function rules(): array
    {
        return [
            'userId' => [
                'required',
                Rule::exists(User::class, 'id')->where('active', 1),
            ],
            'groupId' => [
                'required',
                Rule::exists(Group::class, 'id'),
            ],
            'financeForBusinessPurposes' => [
                'required',
                'boolean',
            ],
            'opportunityId' => [
                'required',
                'string',
            ],
            'applicationType' => [
                'required',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (is_null(ApplicationType::tryFromNull($value))) {
                        $fail("Invalid :attribute `{$value}` specified.");
                    }
                },
            ],
            'status' => [
                'sometimes',
                'required_with:stage',
                new AcceptedEnum(ApplicationStatus::class),
            ],
            'stage' => [
                'sometimes',
                'required_with:status',
                new AcceptedEnum(ApplicationStage::class),
            ],
            'people' => [
                'array',
                sprintf('required_if:applicationType,%s', implode(',', [
                    ApplicationType::consumerIndividual()->value,
                    ApplicationType::consumerJoint()->value,
                    ApplicationType::consumerIndividualNonBorrowingSpouse()->value,
                    ApplicationType::commercialPAYGChattelMortgage()->value,
                    ApplicationType::commercialSoleTrader()->value,
                ])),
                'min:1',
            ],
            'people.*' => [
                'array',
            ],
            'people.*.firstName' => [
                'required',
                'string',
                'min:2',
            ],
            'people.*.middleName' => [
                'nullable',
                'string',
                'min:2',
            ],
            'people.*.lastName' => [
                'required',
                'string',
                'min:2',
            ],
            'people.*.isApplicant' => [
                'required',
                'boolean',
            ],
            'people.*.email' => [
                'nullable',
                'email',
            ],
            'people.*.mobilePhone' => [
                'nullable',
                new MobilePhone(),
            ],
            'people.*.dateOfBirth' => [
                'nullable',
                'date',
            ],
            'people.*.driversLicenceNumber' => [
                'nullable',
                'string',
            ],
            'people.*.driversLicenceCardNumber' => [
                'nullable',
                'string',
            ],
            'people.*.driversLicenceState' => [
                'nullable',
                'string',
                function ($attribute, $value, $fail) {
                    if (is_null(State::tryFrom($value))) {
                        $fail(':attribute is invalid. Must be one of '.implode(', ', State::toValues()));
                    }
                },
            ],
            'people.*.driversLicenceExpiry' => [
                'nullable',
                Rule::date()->after(today()),
            ],
            'people.*.residentialAddress' => [
                'array:streetNumber,streetName,streetType,suburb,state,postcode,country',
            ],
            'businesses' => [
                'array',
                sprintf('required_unless:applicationType,%s', implode(',', [
                    ApplicationType::consumerIndividual()->value,
                    ApplicationType::consumerJoint()->value,
                    ApplicationType::consumerIndividualNonBorrowingSpouse()->value,
                    ApplicationType::commercialPAYGChattelMortgage()->value,
                    ApplicationType::commercialSoleTrader()->value,
                ])),
                'min:1',
            ],
            'businesses.*' => [
                'array',
            ],
            'businesses.*.isApplicant' => [
                'required',
                'boolean',
            ],
            'businesses.*.businessLegalName' => [
                'required',
            ],
            'businesses.*.dateRegisteredABN' => [
                'sometimes',
                'nullable',
                'date',
            ],
            'businesses.*.dateRegisteredGST' => [
                'sometimes',
                'nullable',
                'date',
            ],
            'businesses.*.businessPhoneNumber' => [
                'nullable',
                new AustralianPhone(),
            ],
            'businesses.*.kind' => [
                'nullable',
                Rule::in([
                    Business::company()->label,
                    Business::partnership()->label,
                    Business::trust()->label,
                ]),
            ],
            'businesses.*.notes' => [
                'nullable',
                'string',
            ],
            'businesses.*.registeredAddress' => [
                'array:streetNumber,streetName,streetType,suburb,state,postcode,country',
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $type = ApplicationType::tryFromNull($this->input('applicationType'));

                if (is_null($type)) {
                    return;
                }

                $applicant = match (true) {
                    $type->isConsumerIndividual(),
                    $type->isConsumerJoint(),
                    $type->isConsumerIndividualNonBorrowingSpouse(),
                    $type->isCommercialPAYGChattelMortgage(),
                    $type->isCommercialSoleTrader() => 'people',
                    default => 'businesses',
                };

                if ($this->collect($applicant)->where('isApplicant', true)->isEmpty()) {
                    $validator->errors()->add(
                        key: 'applicant',
                        message: "Applicant missing for application type `{$type->value}`."
                    );
                }
            },
        ];
    }
}
