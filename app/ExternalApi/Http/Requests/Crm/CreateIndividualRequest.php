<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Requests\Crm;

use App\Enums\Crm;
use App\ExternalApi\Http\Requests\ClientTokenRequest;
use App\Rules\AustralianPhone;
use Illuminate\Contracts\Validation\Validator;

class CreateIndividualRequest extends ClientTokenRequest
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
             * The individual's first (given) name.
             *
             * @example "John"
             */
            'firstName' => [
                'required',
                'string',
                'max:255',
            ],

            /**
             * The individual's last (family) name.
             *
             * @example "Smith"
             */
            'lastName' => [
                'required',
                'string',
                'max:255',
            ],

            /**
             * Whether duplicate individuals have been acknowledged.
             * Set to true if the system detects potential duplicates and you wish to proceed anyway.
             *
             * @example false
             */
            'duplicatesAcknowledged' => [
                'sometimes',
                'boolean',
            ],

            /**
             * The individual's middle name.
             *
             * @example "William"
             */
            'middleName' => [
                'nullable',
                'string',
                'max:255',
            ],

            /**
             * The individual's preferred name or nickname.
             *
             * @example "Johnny"
             */
            'preferredName' => [
                'nullable',
                'string',
                'max:255',
            ],

            /**
             * The individual's phone number in Australian format.
             * Accepts mobile and landline numbers with or without country code.
             *
             * @example "0412 345 678"
             */
            'phone' => [
                'nullable',
                'string',
                new AustralianPhone(),
            ],

            /**
             * The individual's email address.
             *
             * @example "john.smith@example.com"
             */
            'email' => [
                'nullable',
                'email',
                'max:255',
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($this->group()->crm !== Crm::NewCRM) {
                    $validator->errors()->add('group', "Individual creation is not available on this endpoint for your group's CRM.");
                }
            },
        ];
    }
}
