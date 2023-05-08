<?php

namespace Database\Seeders\DataMassage;

use App\Http\Helpers\Console;
use App\Models\Flex\Flow;
use Database\Seeders\Flex\V1\Flows\FlowSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

/**
 * !!!!!!!!!!!!!!!
 * !!! WARNING !!!
 * !!!!!!!!!!!!!!!
 *
 * This seeder will delete existing flow records (and replace them with newly seeded versions).
 * This means status data will be lost/reset for the selected flows. Proceed with caution.
 *
 * https://app.clickup.com/t/36609304/FLX-8418
 *
 * php artisan tenant:seed --class="Database\Seeders\DataMassage\FLX8418RefreshMarketingFlowsSeeder" --tenants=your-tenant-id
 *
 * Description:
 * 1. Selected flows to be operated on are defined by $flowSlugs
 * 2. Deletes selected flows
 * 3. Runs the FlowSeeder classs (effectively reseeding the deleted flows)
 * 4. Runs the flow:config generation for selected flows
 */
class FLX8418RefreshMarketingFlowsSeeder extends Seeder
{
    public function run(): void
    {
        Console::log('Running FLX8418RefreshMarketingFlowsSeeder...');

        Log::info('FLX8418RefreshMarketingFlowsSeeder - run...');

        $uuid = tenant('id');

        Log::info('FLX8418RefreshMarketingFlowsSeeder - tenant', [$uuid]);

        $flowSlugs = [
            'flow-1',
            'flow-2',
            'flow-2-1',
            'flow-3',
            'flow-4',
            'flow-3-1',
            'flow-4-1',
            'flow-5-1',
            'flow-5',
            'flow-3-2',
            'flow-5-2',
            'flow-3-3',
            'flow-5-3',
            'flow-3-4',
            'flow-5-4',
            'flow-5-5',
            'flow-5-6',
            'flow-6-1',
            'flow-6-2',
            'flow-7-1',
            'flow-7-2',
            'flow-6-1-1',
            'flow-6-2-1',
            'flow-7-1-1',
            'flow-7-2-1',
            'flow-8-1',
            'flow-8-2',
        ];

        Log::info('FLX8418RefreshMarketingFlowsSeeder - deleting flows...');

        Flow::whereIn('slug', $flowSlugs)->delete();

        Log::info('FLX8418RefreshMarketingFlowsSeeder - seeding flows...');

        Artisan::call('tenants:seed', [
            '--tenants' => [$uuid],
            '--class' => FlowSeeder::class,
            '--force' => true,
        ]);

        Log::info('FLX8418RefreshMarketingFlowsSeeder - generating flow configs...');

        $flowIds = Flow::whereIn('slug', $flowSlugs)->pluck('id')->toArray();

        foreach ($flowIds as $flowId) {
            Artisan::call('flow:config', [
                '--tenants' => $uuid,
                '--id' => $flowId,
            ]);
        }

        Log::info('FLX8418RefreshMarketingFlowsSeeder - ...done!');

        Console::log('Done! See logs for details.');
    }
}
