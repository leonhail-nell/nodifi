<?php

declare(strict_types=1);

namespace App\PositiveSalaryPackaging\Webhooks\Profile;

use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Rules\AcceptedEnum;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Spatie\WebhookClient\WebhookProfile\WebhookProfile;

class PspProfile implements WebhookProfile
{
    /**
     * Determine if the webhook should be processed.
     *
     * @throws HttpResponseException
     */
    public function shouldProcess(Request $request): bool
    {
        $request->validate([
            'applicationGuid' => [
                'required',
                'string',
                'exists:applications,guid',
            ],
            'status' => [
                'required',
                new AcceptedEnum(ApplicationStatus::class),
            ],
            'stage' => [
                'required',
                new AcceptedEnum(ApplicationStage::class),
            ],
            'closeDate' => [
                'nullable',
                'date',
            ],
        ]);

        return true;
    }
}
