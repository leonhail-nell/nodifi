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

        $flowMapping = [

            'b2b-consumer-personal-bid-2'         => 'b2b-consumer-personal-bid-3',
            'b2b-consumer-asset-bid-2'            => 'b2b-consumer-asset-bid-3',

            'b2b-commercial-funding-2'            => 'b2b-commercial-funding-3',
            'b2b-commercial-individual-asset-2'   => 'b2b-commercial-individual-asset-3',
            'b2b-commercial-individual-funding-2' => 'b2b-commercial-individual-funding-3',
            'b2b-consumer-asset-2'                => 'b2b-consumer-asset-3',
            'b2b-consumer-asset-bid-2'            => 'b2b-consumer-asset-bid-3',
            'b2b-consumer-personal-2'             => 'b2b-consumer-personal-3',
            'b2b-consumer-personal-bid-2'         => 'b2b-consumer-personal-bid-3',

            'b2c-commercial-asset-3'              => 'b2c-commercial-asset-4',
            'b2c-commercial-funding-3'            => 'b2c-commercial-funding-4',
            'b2c-commercial-individual-asset-3'   => 'b2c-commercial-individual-asset-4',
            'b2c-commercial-individual-funding-3' => 'b2c-commercial-individual-funding-4',
            'b2c-consumer-asset-3'                => 'b2c-consumer-asset-4',
            'b2c-consumer-personal-3'             => 'b2c-consumer-personal-4',
        ];

        foreach($flowMapping as $oldFlow => $newFlow) {
            $this->generateNewFlowStepStatuses($oldFlow, $newFlow);
        }
    }

    private function generateNewFlowStepStatuses($oldFlow, $newFlow) {

        $oldFlow = $this->flows::where('slug', $oldFlow)->first();
        $applications = $this->drafts->whereHas('flowStatuses', function($query) use ($oldFlow) {
            $query->where('flow_id', $oldFlow->id)->where('completed', 0);
        })->get();

        if ($applications->isEmpty()) return;

        $newFlow = $this->flows::where('slug', $newFlow)->first();
        $newFlowSteps = $newFlow->steps()->get();

        foreach($applications as $app) {

            $oldFlowStatus = $app->flowStatuses()->where('flow_id', $oldFlow->id)->first();

            $flowStatus = $app->flowStatuses()->create([
                'completed' => 0
            ]);

            $flowStatus->flow()->associate($newFlow)->save();

            $this->generateStepStatuses($app, $flowStatus, $newFlowSteps, $oldFlowStatus);
        }

        $oldFlowStatus->completed = 1;
        $oldFlowStatus->save();
    }

    private function generateStepStatuses($app, $flowStatus, $newSteps, $oldFlowStatus) {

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
    }
}