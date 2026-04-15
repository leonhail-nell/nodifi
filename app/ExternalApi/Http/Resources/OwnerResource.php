<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Resources;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Owner resource for External API.
 *
 * @mixin User
 */
class OwnerResource extends JsonResource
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
             * The unique identifier of the owner.
             *
             * @example 12345
             */
            'id' => $this->id,

            /**
             * The full name of the owner.
             *
             * @example "John Smith"
             */
            'name' => $this->name,

            /**
             * The email address of the owner.
             *
             * @example "john.smith@example.com"
             */
            'email' => $this->email,
        ];
    }
}
