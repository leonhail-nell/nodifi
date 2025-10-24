<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Http\Requests\AccountProvisionRequest;
use App\MyCRM\Subscription\Actions\CreateOrUpdateGroupFromSubscription;
use App\MyCRM\Subscription\Actions\CreateOrUpdateUserFromSubscription;
use App\MyCRM\Subscription\Data\Subscription;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * This service is setup specifically for MyCRM users.
 *
 * It allows anyone with read-all-users permissions to provision partners
 * (groups) and users in Nodifi via this auth protected Nodifi endpoint.
 */
class AccountProvisionServiceController
{
    public function __invoke(AccountProvisionRequest $request): JsonResponse
    {
        $payload = ProxyHelpers::standardPayload($request->json('data'));

        Log::info('Account Provision Service Payload', [
            'payload' => $payload,
        ]);

        $message = 'Group created succesfully. User created succesfully';
        $groupId = $userId = null;

        try {
            $subscription = Subscription::fromArray($payload);

            [$groupId, $userId] = DB::transaction(fn () => [
                app(CreateOrUpdateGroupFromSubscription::class)->__invoke($subscription),
                app(CreateOrUpdateUserFromSubscription::class)->__invoke($subscription),
            ]);
        } catch (Exception $e) {
            Log::error('Account Provision Service encountered error: {error}', [
                'error' => $message = 'Failed to provision: '.$e->getMessage(),
            ]);
        }

        return response()->json([
            'data' => [
                'message' => $message,
                'group-id' => $groupId,
                'user-id' => $userId,
            ],
        ]);
    }
}
