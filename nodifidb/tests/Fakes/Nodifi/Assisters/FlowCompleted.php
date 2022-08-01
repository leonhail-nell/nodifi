<?php

namespace Tests\Fakes\Nodifi\Assisters;

use App\Jobs\Salesforce\FlowCompleted as SalesforceFlowCompleted;
use App\Models\Application\Application;
use App\Models\Flex\Flow;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\App;

class FlowCompleted
{
    public bool $success;

    public function __construct(Application $application, Flow $flow, Auth $auth, string $ip, int $client, bool $success = true)
    {
        $this->job = App::make(SalesforceDataController::class, [
            'application' => $application,
            'flow' => $flow,
            'auth' => $auth,
            'ip' => $ip,
            'client' => $client
        ]);

        Log::info('Fake FlowCompleted ', [$application, $flow, $auth, $ip, $client]);

        $this->success = $success;
    }

    public function handle()
    {
        if (! $this->job->success) {
            return $this->job->failed();
        }

        $this->job->success("test_sf_object_id");
    }

}
