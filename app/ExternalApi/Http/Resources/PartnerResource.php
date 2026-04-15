<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Resources;

use App\Models\Application\Group;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Group
 */
class PartnerResource extends JsonResource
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
             * The unique identifier of the partner.
             *
             * @example 12345
             */
            'id' => $this->id,

            /**
             * The external identifier used to reference this partner in external systems.
             *
             * @example "PARTNER-001"
             */
            'externalId' => $this->external_identifier,

            /**
             * The display name of the partner organisation.
             *
             * @example "Acme Finance Brokers"
             */
            'name' => $this->name,

            /**
             * The custom domain used for the partner's white-label portal. Null if no custom domain is configured.
             *
             * @example "portal.acmefinance.com"
             */
            'domain' => $this->partnerPortalDomain?->domain,

            /**
             * The broker group that this partner belongs to.
             */
            'brokerGroup' => BrokerGroupResource::make($this->whenLoaded('destinationGroup')),
        ];
    }
}
