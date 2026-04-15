<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Enums\Crm;
use App\Models\Application\Lead;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Lead
 */
class CreateLeadResponse extends JsonResource
{
    public function toArray($request): array
    {
        return [
            /**
             * The id in Nodifi of the lead created
             *
             * @var int
             *
             * @example 23498239408234
             */
            'id' => $this->id,

            /**
             * @var string
             *
             * @example 92fd5fcc-f0c6-4f96-8ce7-cd2156fabac3
             */
            'guid' => $this->application?->guid,
            /**
             * The id you provided to the create lead endpoint, if it was specified
             *
             * @var string
             *
             * @example 21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98
             */
            'external_id' => $this->external_id ?: null,
            /**
             * The id of the Lead in the CRM
             *
             * @var string
             *
             * @example 00QMn00000JdEmXMAV
             */
            'crm_id' => match ($this->application?->group?->crm) {
                Crm::NodifiCRM => $this->nodifi_crm_reference,
                default => $this->id,
            },
        ];
    }
}
