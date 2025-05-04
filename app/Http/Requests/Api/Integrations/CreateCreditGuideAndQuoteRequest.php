<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Integrations;

use Illuminate\Support\Str;

class CreateCreditGuideAndQuoteRequest extends ClientGroupFormRequest
{
    public function rules(): array
    {
        return [
            /**
             * The first name of the applicant, or a placeholder if you will be handling string replacement.
             *
             * @example {{ APPLICANT_FIRST_NAME }}
             */
            'firstName' => [
                'required',
                'string',
            ],
            /**
             * The last name of the applicant, or a placeholder if you will be handling string replacement.
             *
             * @example {{ APPLICANT_LAST_NAME }}
             */
            'lastName' => [
                'required',
                'string',
            ],
            /**
             * The date the document was signed by the applicant, or a placeholder for later replacement.
             *
             * @example {{ APPLICANT_SIGN_DATE }}
             *
             * @default [[d|1]]
             */
            'dateSigned' => [
                'nullable',
                'string',
            ],
            /**
             * The applicant's signature, or a placeholder for later replacement.
             *
             * @example {{ APPLICANT_SIGNATURE }}
             *
             * @default [[s|1]]
             */
            'signature' => [
                'nullable',
                'string',
            ],
        ];
    }

    public function applicantName(): string
    {
        return Str::of(implode(' ', $this->only('firstName', 'lastName')))
            ->squish()
            ->trim()
            ->toString();
    }
}
