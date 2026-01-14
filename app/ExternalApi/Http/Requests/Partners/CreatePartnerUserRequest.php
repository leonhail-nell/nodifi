<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Requests\Partners;

use App\ExternalApi\Http\Concerns\HasNoUser;
use App\ExternalApi\Http\Requests\ClientTokenRequest;
use App\Models\Application\Group;
use App\Rules\MobilePhone;
use Illuminate\Auth\Access\Response;
use Illuminate\Container\Attributes\RouteParameter;

class CreatePartnerUserRequest extends ClientTokenRequest
{
    use HasNoUser;

    public function authorize(#[RouteParameter('partner')] Group $partner): Response
    {
        return $partner->destinationGroup?->is($this->group())
            ? Response::allow()
            : Response::deny();
    }

    public function rules(): array
    {
        return [
            /**
             * Unique external identifier for the user within the partner organisation.
             *
             * @example "USER-001"
             */
            'externalId' => [
                'required',
                'string',
                'max:255',
            ],

            /**
             * The user's first name.
             *
             * @example "John"
             */
            'firstName' => [
                'required',
                'string',
                'max:255',
            ],

            /**
             * The user's last name.
             *
             * @example "Smith"
             */
            'lastName' => [
                'required',
                'string',
                'max:255',
            ],

            /**
             * The user's email address.
             *
             * @example "john.smith@example.com"
             */
            'email' => [
                'required',
                'email',
            ],

            /**
             * The user's mobile phone number.
             *
             * @example "+61412345678"
             */
            'mobile' => [
                'nullable',
                new MobilePhone(),
            ],
        ];
    }
}
