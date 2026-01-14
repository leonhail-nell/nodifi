<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\User
 */
class PartnerUserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            /**
             * The unique identifier of the user.
             *
             * @example 67890
             */
            'id' => $this->id,

            /**
             * The ID of the partner organisation this user belongs to.
             *
             * @example 12345
             */
            'partnerId' => $this->default_group_id,

            /**
             * The external identifier used to reference this user in external systems.
             *
             * @example "USER-001"
             */
            'externalId' => $this->external_identifier,

            /**
             * The user's first name.
             *
             * @example "John"
             */
            'firstName' => $this->first_name,

            /**
             * The user's last name.
             *
             * @example "Smith"
             */
            'lastName' => $this->last_name,

            /**
             * The user's email address.
             *
             * @example "john.smith@example.com"
             */
            'email' => $this->email,

            /**
             * The user's mobile phone number. Null if not provided.
             *
             * @example "+61412345678"
             */
            'mobile' => $this->phone,
        ];
    }
}
