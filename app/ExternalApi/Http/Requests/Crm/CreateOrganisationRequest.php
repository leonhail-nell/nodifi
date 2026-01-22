<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Requests\Crm;

use App\Enums\Crm;
use App\Enums\TrustType;
use App\ExternalApi\Enums\Business;
use App\ExternalApi\Http\Requests\ClientTokenRequest;
use App\Rules\AcceptedEnum;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;

class CreateOrganisationRequest extends ClientTokenRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            /**
             * The organisation's entity type.
             *
             * @var \App\ExternalApi\Enums\Business
             */
            'entityType' => [
                'required',
                new AcceptedEnum(Business::class),
            ],

            /**
             * The type of trust. Required if entityType is "Trust".
             *
             * @var \App\Enums\TrustType|null
             */
            'trustType' => [
                'nullable',
                Rule::requiredIf(Business::tryFrom($this->input('entityType'))?->isTrust() ?: false),
                Rule::enum(TrustType::class),
            ],

            /**
             * Australian Business Number (ABN) - 11 digits.
             *
             * @example "12345678901"
             */
            'abn' => [
                'nullable',
                'string',
                'size:11',
            ],

            /**
             * Australian Company Number (ACN) - 9 digits.
             *
             * @example "123456789"
             */
            'acn' => [
                'nullable',
                'string',
                'size:9',
            ],

            /**
             * The organisation's legal name.
             *
             * @example "Example Pty Ltd"
             */
            'legalName' => [
                'nullable',
                'string',
                'max:255',
            ],

            /**
             * The organisation's trading or business name.
             *
             * @example "Example Business"
             */
            'businessName' => [
                'nullable',
                'string',
                'max:255',
            ],

            /**
             * Whether duplicate organisations have been acknowledged.
             * Set to true if the system detects potential duplicates and you wish to proceed anyway.
             *
             * @example false
             */
            'duplicatesAcknowledged' => [
                'sometimes',
                'boolean',
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($this->group()->crm !== Crm::NewCRM) {
                    $validator->errors()->add('group', "Organisation creation is not available on this endpoint for your group's CRM.");
                }
            },
        ];
    }
}
