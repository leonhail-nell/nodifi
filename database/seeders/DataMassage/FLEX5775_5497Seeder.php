<?php

namespace Database\Seeders\DataMassage;

use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\Services\EvaluateStepStatesService as EvaluateService;
use Illuminate\Database\Seeder;

/**
 * https://positivegroup.atlassian.net/browse/FLEX1-5497
 * https://positivegroup.atlassian.net/browse/FLEX1-5775.
 *
 * php artisan tenant:seed --class="Database\Seeders\DataMassage\FLEX5775_5497Seeder" --tenants=your-tenant-id
 */
class FLEX5775_5497Seeder extends Seeder
{
    private $flows;

    public function run(): void
    {
        $this->flows = Resources::getClass('flows');

        $flowMapping = [

            'b2b-consumer-personal-bid-2' => 'b2b-consumer-personal-bid-3',
            'b2b-consumer-asset-bid-2' => 'b2b-consumer-asset-bid-3',

            'b2b-commercial-funding-2' => 'b2b-commercial-funding-3',
            'b2b-commercial-individual-asset-2' => 'b2b-commercial-individual-asset-3',
            'b2b-commercial-individual-funding-2' => 'b2b-commercial-individual-funding-3',
            'b2b-commercial-asset-2' => 'b2b-commercial-asset-3',
            'b2b-consumer-asset-2' => 'b2b-consumer-asset-3',
            'b2b-consumer-personal-2' => 'b2b-consumer-personal-3',

            'b2c-commercial-asset-3' => 'b2c-commercial-asset-4',
            'b2c-commercial-funding-3' => 'b2c-commercial-funding-4',
            'b2c-commercial-individual-asset-3' => 'b2c-commercial-individual-asset-4',
            'b2c-commercial-individual-funding-3' => 'b2c-commercial-individual-funding-4',
            'b2c-consumer-asset-3' => 'b2c-consumer-asset-4',
            'b2c-consumer-personal-3' => 'b2c-consumer-personal-4',
        ];

        foreach ($flowMapping as $oldFlow => $newFlow) {
            $this->makeNewFlowStatuses($oldFlow, $newFlow);
        }
    }

    private function makeNewFlowStatuses($oldFlow, $newFlow)
    {
        $oldFlow = $this->flows::where('slug', $oldFlow)->first();
        $applications = Resources::getClass('applications')::query()
            ->whereNull('archived_at')
            ->has('loan')
            ->whereHas('sub', fn ($query) => $query->whereNull('sf_lead'))
            ->whereHas('users', fn ($query) => $query->active())
            ->whereHas('flowStatuses', function ($query) use ($oldFlow) {
                $query->where('flow_id', $oldFlow->id)->where('completed', 0);
            })
            ->get();

        if ($applications->isEmpty()) {
            $this->command->info(
                "0 applications statuses cloned from '".$oldFlow->slug."' (id: ".$oldFlow->id.") to '".$newFlow."'"
            );

            return;
        }

        $newFlow = $this->flows::where('slug', $newFlow)->first();
        $newFlowSteps = $newFlow->steps()->get();

        foreach ($applications as $app) {
            $oldFlowStatus = $app->flowStatuses()->where('flow_id', $oldFlow->id)->first();

            $flowStatus = $app->flowStatuses()->create([
                'current_step' => 1,
                'highest_step' => 1,
                'completed' => 0,
            ]);

            $flowStatus->flow()->associate($newFlow)->save();

            $this->makeStepStatuses($app, $flowStatus, $newFlowSteps, $oldFlowStatus);

            $oldFlowStatus->completed = 1;
            $oldFlowStatus->save();

            (new EvaluateService($flowStatus, false))->process();
        }

        $this->command->info(
            $applications->count()." applications statuses cloned from '".$oldFlow->slug."' (id: ".$oldFlow->id.')'.
            " to '".$newFlow->slug."' (id: ".$newFlow->id.')'.
            " with application ids:\n".implode(',', $applications->pluck('id')->toArray())
        );
    }

    private function makeStepStatuses($app, $flowStatus, $newSteps, $oldFlowStatus)
    {
        $count = 0;
        foreach ($newSteps as $step) {
            $oldStepStatus = $oldFlowStatus->stepStatuses()->whereHas('step', function ($query) use ($step) {
                $query->where('name', $step->name);
            })->first();

            if (is_null($oldStepStatus)) {
                continue;
            }

            $stepStatus = $app->stepStatuses()->create([
                'value' => $oldStepStatus->value,
            ]);

            $stepStatus->step()->associate($step);
            $stepStatus->flowStatus()->associate($flowStatus);
            $stepStatus->save();
            $count++;
        }
    }
}
