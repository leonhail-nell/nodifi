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
final class GetReferralStatusResponse extends JsonResource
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
        ];
    }
}
