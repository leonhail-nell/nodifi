<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Requests;

use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\Crm\Rules\Ruleset;
use App\Enums\TrustType;
use App\Nodifi\Enum\Kinds;
use App\Rules\AcceptedEnum;
use App\Rules\AustralianPhone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrganisationRequest extends FormRequest
{
    public function rules()
    {
        return [
            'duplicatesChecked' => [
                'nullable',
                'boolean',
            ],
            'entityType' => [
                'required',
                new AcceptedEnum(Kinds\Business::class),
            ],
            'trustType' => [
                'required_if:entityType,'.Kinds\Business::trust()->value,
                Rule::enum(TrustType::class),
            ],
            'abn' => [
                'nullable',
                'string',
                'size:11',
            ],
            'acn' => [
                'nullable',
                'string',
                'size:9',
            ],
            'legalName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'businessName' => [
                'nullable',
                'string',
                'max:255',
            ],
            ...Ruleset::address('primaryBusinessLocation'),
            'website' => [
                'nullable',
                'string',
                'url:http,https',
            ],
            'abnRegistrationDate' => [
                'nullable',
                'date:Y-m-d',
            ],
            'gstRegistrationDate' => [
                'nullable',
                'date:Y-m-d',
            ],
            'phone' => [
                'nullable',
                new AustralianPhone(),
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
                Rule::requiredIf(filled($type = $this->enum('introducerAgreementType', IntroducerAgreementType::class)) && $type !== IntroducerAgreementType::None),
                Rule::enum(IntroducerCategory::class),
            ],
            'introducerOtherCategory' => [
                'nullable',
                'string',
                Rule::requiredIf(filled($category = $this->enum('introducerCategory', IntroducerCategory::class)) && $category === IntroducerCategory::Other),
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
