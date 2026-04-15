<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Integrations;

use App\Enums\RequestHeader;
use App\Models\Passport\Client;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Passport\Guards\TokenGuard;

class CreatePrivacyDisclosureRequest extends ClientGroupFormRequest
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

    protected function groupAndUserAccessible(): bool
    {
        /** @var TokenGuard */
        $guard = Auth::guard('api');

        /** @var Client */
        $client = $guard->client();

        return $client->groups()
            ->where('groups.id', '=', $this->header(RequestHeader::NodifiGroupId->value))
            ->exists();
    }

    protected function headersPresent(): bool
    {
        if (blank($this->headers->get(RequestHeader::NodifiGroupId->value))) {
            return false;
        }

        return true;
    }
}
