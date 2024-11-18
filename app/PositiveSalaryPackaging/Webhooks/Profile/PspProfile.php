<?php

declare(strict_types=1);

namespace App\PositiveSalaryPackaging\Webhooks\Profile;

use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Rules\AcceptedEnum;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Spatie\WebhookClient\WebhookProfile\WebhookProfile;

class PspProfile implements WebhookProfile
{
    /**
     * Determine if the webhook should be processed.
     *
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    public function shouldProcess(Request $request): bool
    {
        $requestValidation = Validator::make(
            $request->all(), [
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
            ]);

        if ($requestValidation->fails()) {
            Log::info('Failed to process PSP Webhook', ['payload' => $request->all()]);

            throw new HttpResponseException(response()->json([
                'fields' => $requestValidation->errors()->keys(),
                'errors' => $requestValidation->errors()->all(),
            ], 400));
        }

        return $requestValidation->passes();
    }
}
