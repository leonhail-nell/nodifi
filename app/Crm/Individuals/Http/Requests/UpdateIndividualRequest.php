<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Requests;

use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\Crm\Rules\Ruleset;
use App\Rules\AustralianPhone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateIndividualRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'firstName' => [
                'required',
                'string',
            ],
            'middleName' => [
                'nullable',
                'string',
            ],
            'lastName' => [
                'required',
                'string',
            ],
            'preferredName' => [
                'nullable',
                'string',
            ],
            'phone' => [
                'nullable',
                new AustralianPhone(),
            ],
            'email' => [
                'nullable',
                'email',
            ],
            'dateOfBirth' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],
            'isSoleTrader' => [
                'required',
                'bool',
            ],
            ...Ruleset::address('residentialAddress'),
            ...Ruleset::address('postalAddress'),
            'abn' => [
                'nullable',
                'string',
                'size:11',
            ],
            'legalEntityName' => [
                'nullable',
                'string',
            ],
            'businessName' => [
                'nullable',
                'string',
            ],
            ...Ruleset::address('primaryBusinessLocation'),
            'website' => [
                'nullable',
                'url:http,https',
            ],
            'abnRegistrationDate' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],
            'gstRegistrationDate' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],
            'businessBackground' => [
                'nullable',
                'string',
            ],
            'introducerAgreementType' => [
                'nullable',
                Rule::enum(IntroducerAgreementType::class),
            ],
            'introducerCategory' => [
                'nullable',
                Rule::requiredIf($this->enum('introducerAgreementType', IntroducerAgreementType::class) !== IntroducerAgreementType::None),
                Rule::enum(IntroducerCategory::class),
            ],
            'introducerOtherCategory' => [
                'nullable',
                'string',
                Rule::requiredIf($this->enum('introducerCategory', IntroducerCategory::class) === IntroducerCategory::Other),
            ],
            'introducerPrimaryEmail' => [
                'nullable',
                'email',
            ],
            'introducerSecondaryEmail' => [
                'nullable',
                'email',
            ],
            'introducerBankAccountName' => [
                'nullable',
                'string',
            ],
            'introducerBankAccountBsb' => [
                'nullable',
                'string',
                'numeric',
                'max_digits:6',
            ],
            'introducerBankAccountNumber' => [
                'nullable',
                'string',
                'numeric',
            ],
        ];
    }
}
