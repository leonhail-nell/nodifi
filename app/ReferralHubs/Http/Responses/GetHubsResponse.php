<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Responses;

use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\ReferralHub;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin ReferralHub
 */
final class GetHubsResponse extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            /**
             * The id of the hub used in subsequent requests
             *
             * @var int
             *
             * @example 938958279267520512
             */
            'id' => $this->id,

            /**
             * The name the hub
             *
             * @var string
             *
             * @example LMG Asset Finance (Formerly Nodifi)
             */
            'name' => $this->name,

            /**
             * The description of the hub
             *
             * @var string
             *
             * @example This is a hub
             */
            'description' => $this->description,

            /**
             * The logo of the hub
             *
             * @var string
             *
             * @example https://example.com/logo.png
             */
            'logo' => $this->logo_path,

            /**
             * The supported loan types for the hub
             *
             * @var array<App\Enums\ReferralHubs\ReferralLoanType>
             */
            'loan_types' => $this->loan_types?->except(ReferralHubLoanType::CommercialAssetCopilot->value)->toArray() ?: [],

            /**
             * The operating states the hub supports
             *
             * @var array<App\Leads\Enum\State>
             */
            'operating_states' => $this->states?->toArray() ?: [],
        ];
    }
}
