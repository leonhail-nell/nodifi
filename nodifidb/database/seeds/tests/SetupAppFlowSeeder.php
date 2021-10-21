<?php

use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\Services\EvaluateStepStatesService;
use Illuminate\Database\Seeder;

// php artisan tenant:seed --class=SetupAppFlowSeeder --tenants=your-tenant-id
class SetupAppFlowSeeder extends Seeder
{
    const STEP_STATUS_VALUES = ['pristine', 'dirty', 'valid'];
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $flows = [
            'b2b-consumer-personal-bid-2',
            'b2b-consumer-asset-bid-2',

            'b2b-commercial-funding-2',
            'b2b-commercial-individual-asset-2',
            'b2b-commercial-individual-funding-2',
            'b2b-consumer-asset-2',
            'b2b-consumer-asset-bid-2',
            'b2b-consumer-personal-2',
            'b2b-consumer-personal-bid-2',

            'b2c-commercial-asset-3',
            'b2c-commercial-funding-3',
            'b2c-commercial-individual-asset-3',
            'b2c-commercial-individual-funding-3',
            'b2c-consumer-asset-3',
            'b2c-consumer-personal-3',
        ];

        foreach($flows as $slug) {
            $this->createAppFlow($slug);
        }
    }

    private function createAppFlow($slug) {

        $flow = $this->resource('flows')::where('slug', $slug)->first();

        Console::log("Creating Application with Flow: $flow->slug", true);

        $application = $this->resource('applications')::create([
            'group_id' => 1,
        ]);

        Console::log("Created Application: $application->id", true);

        $flowStatus = $application->flowStatuses()->create([
            'flow_id' => $flow->id,
            'current_step' => null,
            'highest_step' => null,
            'completed' => 0,
        ]);

        Console::log("Created Flow Status: $flowStatus->id", true);

        // $stepsWithStates = EvaluateStepStatesService::getStepWithStates($flow);

        $flowConfig = json_decode($flow->config, true);
        $flowSteps = $flowConfig['flow']['steps'];

        foreach($flowSteps as $step) {

            $stepStatus = $flowStatus->stepStatuses()->create([
                'value' => self::STEP_STATUS_VALUES[array_rand(self::STEP_STATUS_VALUES, 1)],
                'step_id' => $step['id']
            ]);

            // Console::log("Created Step Status: $stepStatus->id", true);
        }

        $this->createFamRecords($application);

        Console::log("-----------------------------------------------------------", true);
    }

    private function createFamRecords($app) {

        // * loan
        $app->loan()->create([
            'finance_for_business_purposes' => 'No',
            'loan_type' => 'Unsecured',
        ]);

        // * sub
        $app->sub()->create([]);

        // * owner and users
        $user = $this->resource('users')::find(1);
        $app->owner()->associate($user)->save();
        $app->users()->save($user);

        // * purchases
        $app->purchases()->create(
            [
                'purchase_known' => 'Yes'
            ]
        );

        // * primary applicant
        $primaryApplicant = $app->people()->create([
            'first_name' => 'James',
            'last_name' => 'Peterson',
        ]);

        $part = $primaryApplicant->parentParts()->create([
            'kind_id' => '3-2', // Applicant
            'priority' => 1,
        ]);
        $part->application()->associate($app)->save();

        // * primary applicant current occupancy
        $currentOccupancy = $primaryApplicant->occupancies()->create([
            'application_id'       => $app->id,
            'occupancy_situation'  => 'Current',
            // 'residential_category' => 'Renting', // or Owner Occupied

        ]);

        // * primary applicant current income
        $currentIncome = $primaryApplicant->incomes()->create([
            'application_id'   => $app->id,
            'income_situation' => 'Current',
            // 'kind_id'          => '12-29', // 12-28
        ]);
    }

    private function resource($name) {
        return Resources::getClass($name);
    }
}
