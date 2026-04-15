<?php

declare(strict_types=1);

namespace App\IntroducerApi\Http\Responses;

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
            'externalId' => $this->lead?->external_id,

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
             * The broker the referral has been assigned to
             */
            'broker' => BrokerResponse::make($this->owner),
        ];
    }
}
