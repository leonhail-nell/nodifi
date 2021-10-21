<?php

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Database\Seeder;

/**
 * https://positivegroup.atlassian.net/browse/FLEX1-5497
 * https://positivegroup.atlassian.net/browse/FLEX1-5775
 *
 * php artisan tenant:seed --class=FLEX5775_5497Seeder --tenants=your-tenant-id
 */
class FLEX5775_5497Seeder extends Seeder
{
    private $flows;
    private $drafts;

    public function run()
    {
        $this->flows = Resources::getClass('flows');

        $applications = Resources::getClass('applications');
        $this->drafts = $applications::drafts();

        $this->generateNewFlowStepStatuses('b2b-consumer-personal-bid-2', 'b2b-consumer-personal-bid-3');
        $this->generateNewFlowStepStatuses('b2b-consumer-asset-bid-2', 'b2b-consumer-asset-bid-3');

    }

    private function generateNewFlowStepStatuses($oldFlow, $newFlow) {

        $oldFlow = $this->flows::where('slug', $oldFlow)->first();
        $draftsToBeUpdated = $this->drafts->whereHas('flowStatuses', function($query) use ($oldFlow) {
            $query->where('flow_id', $oldFlow->id)->where('completed', 0);
        })->get();

        $newFlow = $this->flows::where('slug', $newFlow)->first();
        $newFlowSteps = $newFlow->steps()->get();

        foreach($draftsToBeUpdated as $app) {

            $flowStatus = $app->flowStatuses()->create([
                'completed' => 0
            ]);

            $flowStatus->flow()->associate($newFlow)->save();

            $this->generateStepStatuses($app, $flowStatus, $newFlowSteps, $oldFlow);
        }
    }

    private function generateStepStatuses($app, $flowStatus, $newSteps, $oldFlow) {

        $oldFlowStatus = $app->flowStatuses()->where('flow_id', $oldFlow->id)->first();

        $count = 0;
        foreach($newSteps as $step) {

            $oldStepStatus = $oldFlowStatus->stepStatuses()->whereHas('step', function($query) use ($step) {
                $query->where('name', $step->name);
            })->first();

            if (is_null($oldStepStatus)) continue;

            $stepStatus = $app->stepStatuses()->create([
                'value' => $oldStepStatus->value
            ]);

            $stepStatus->step()->associate($step);
            $stepStatus->flowStatus()->associate($flowStatus);
            $stepStatus->save();
            $count++;
        }

        $oldFlowStatus->completed = 1;
        $oldFlowStatus->save();
    }
}