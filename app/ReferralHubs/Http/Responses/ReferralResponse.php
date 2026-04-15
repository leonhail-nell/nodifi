<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Responses;

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Application
 */
final class ReferralResponse extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            /**
             * The guid in Nodifi of the referral created
             *
             * @var string
             *
             * @example 21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98
             */
            'guid' => $this->guid,

            /**
             * The external id of the referral created if provided
             *
             * @var string
             *
             * @example eae8bdcb-74b2-497e-9ef9-eae821fd0eb0
             */
            'external_id' => $this->lead?->external_id,

            /**
             * The id of the hub who received the referral
             *
             * @var int
             *
             * @example 938958279267520512
             */
            'hub_id' => $this->referred_to_id,

            /**
             * The current status for the referral
             *
             * @var string
             *
             * @example Draft
             */
            'status' => $this->status?->label ?: ApplicationStatus::draft()->label,

            /**
             * The current stage for the referral
             *
             * @var string
             *
             * @example New
             */
            'stage' => $this->stage?->label ?: ApplicationStage::new()->label,

            /**
             * The name of the broker the referral has been assigned to
             *
             * @var string
             *
             * @example John Ultimo
             */
            'broker_name' => $this->owner?->name,

            /**
             * The name of the broker the referral has been assigned to
             *
             * @var string
             *
             * @example john@ultimo.finance
             */
            'broker_email' => $this->owner?->email,

            /**
             * The name of the broker the referral has been assigned to
             *
             * @var string
             *
             * @example 0400 123 456
             */
            'broker_phone' => $this->owner?->phone,

            /**
             * Estimated commission for the referral
             *
             * @var float
             *
             * @example 100.00
             */
            'estimated_commission' => $this->actual_partner_split,
        ];
    }
}
