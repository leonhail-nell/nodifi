<?php

declare(strict_types=1);

namespace App\Equifax\Requests;

use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\FormRequest\ReportMethod;
use App\Equifax\Enums\InterfaceScoreCard;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Gender;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ApplicationApplyRequest extends FormRequest
{
    public function rules()
    {
        return [
            'personId' => [
                'required',
                'string',
                Rule::exists(Person::class, 'id')->where('application_id', $this->route('application')?->id), // @phpstan-ignore-line
            ],
            'reportMethod' => [
                'required',
                Rule::enum(ReportMethod::class),
            ],
            'fileNumber' => [
                'exclude_if:reportMethod,Personal Details',
                'requiredIf:reportMethod,File Number',
                'string',
                'max:10',
            ],
            'fullName' => [
                'exclude_if:reportMethod,File Number',
                'requiredIf:reportMethod,Personal Details',
                'string',
            ],
            'firstName' => [
                'exclude_if:reportMethod,File Number',
                'requiredIf:reportMethod,Personal Details',
                'string',
                'max:100',
            ],
            'middleName' => [
                'exclude_if:reportMethod,File Number',
                'nullable',
                'string',
                'max:100',
            ],
            'lastName' => [
                'exclude_if:reportMethod,File Number',
                'requiredIf:reportMethod,Personal Details',
                'string',
                'max:100',
            ],
            'gender' => [
                'exclude_if:reportMethod,File Number',
                'requiredIf:reportMethod,Personal Details',
                new AcceptedEnum(Gender::class),
            ],
            'dateOfBirth' => [
                'exclude_if:reportMethod,File Number',
                'requiredIf:reportMethod,Personal Details',
                'date_format:Y-m-d',
                'before:today',
            ],
            'driversLicenceNumber' => [
                'exclude_if:reportMethod,File Number',
                'nullable',
                'string',
            ],
            'scorecardId' => [
                'exclude_if:permissionType,Commercial',
                'requiredIf:permissionType,Consumer',
                'array',
                'between:1,3',
            ],
            'scorecardId.*' => [
                Rule::enum(InterfaceScoreCard::class),
            ],
            'permissionType' => [
                'required',
                Rule::enum(PermissionType::class),
            ],
            'creditFileConsent' => [
                'required',
                'boolean',
                'accepted',
            ],
            'consumerCommercialConsent' => [
                'requiredIf:permissionType,Commercial',
                'boolean',
            ],
        ];
    }

    public function person(): Person
    {
        return Person::findOrFail($this->string('personId')->toString());
    }
}
