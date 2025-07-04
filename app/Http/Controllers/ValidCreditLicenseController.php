<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Application\Application;
use App\MyCRM\MyCrm;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class ValidCreditLicenseController extends Controller
{
    public function __construct(protected MyCrm $mycrm) {}

    public function __invoke(
        Application $application,
    ) {
        try {
            $this->validateDataInMyCRM($application);

            return response()->json(['message' => 'Valid credit license details'], Response::HTTP_OK);
        } catch (Throwable $e) {
            Log::info('Incomplete Broker Credit License', [
                'application' => $application->guid,
                'error' => $e->getMessage(),
            ]);

            return response()->json(['message' => 'Credit license not configured.'], Response::HTTP_BAD_REQUEST);
        }
    }

    private function validateDataInMyCRM(Application $application): void
    {
        $owner = $application->loan_writer;

        throw_if(
            is_null($owner?->mycrm_id),
            new RuntimeException("Unable to get credit license information without a `mycrm_id`, missing on user {$owner?->id}"),
        );

        // If Saloon doesn't throw, we know this is successful, and we have a valid credit license.
        $this->mycrm->onBehalfOfUser((int) $owner->mycrm_id)->brokers()->license((int) $owner->mycrm_id);
    }
}
