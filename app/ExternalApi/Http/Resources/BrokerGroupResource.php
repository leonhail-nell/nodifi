<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Resources;

use App\Models\Application\Group;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Broker group resource for External API.
 *
 * @mixin Group
 */
class BrokerGroupResource extends JsonResource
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
             * The unique identifier of the broker group.
             *
             * @example 12345
             */
            'id' => $this->id,

            /**
             * The display name of the broker group.
             *
             * @example "Acme Finance Brokers"
             */
            'name' => $this->name,
        ];
    }
}
