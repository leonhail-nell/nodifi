<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Requests\Partners;

use App\ExternalApi\Http\Concerns\HasNoUser;
use App\ExternalApi\Http\Requests\ClientTokenRequest;

class CreatePartnerRequest extends ClientTokenRequest
{
    use HasNoUser;

    public function rules(): array
    {
        return [
            /**
             * Unique external identifier for the partner organisation.
             * Used to reference the partner in external systems.
             *
             * @example "PARTNER-001"
             */
            'externalId' => [
                'required',
                'string',
            ],

            /**
             * The display name of the partner organisation.
             *
             * @example "Acme Finance Brokers"
             */
            'name' => [
                'required',
                'string',
                'max:255',
            ],
        ];
    }
}
