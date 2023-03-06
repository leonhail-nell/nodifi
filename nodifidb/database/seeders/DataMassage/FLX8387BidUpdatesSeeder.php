<?php

namespace Database\Seeders\DataMassage;

use App\Http\Helpers\Console;
use App\Models\Flex\Flow;
use App\Models\Flex\MethodType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

/**
 * https://app.clickup.com/t/36609304/FLX-8387.
 *
 * php artisan tenant:seed --class="Database\Seeders\DataMassage\FLX8387BidUpdatesSeeder" --tenants=your-tenant-id
 *
 * Description:
 * Updates methodTypes to $newMethodType for the state methods, on selected steps on selected $flows (careful, it will do all states, regardless of their existing method)
 */
class FLX8387BidUpdatesSeeder extends Seeder
{
    public function run()
    {
        Console::log('Running FLX8387BidUpdatesSeeder...');

        Log::info('FLX8387BidUpdatesSeeder - run...');

        $newMethodTypeName = 'b2bEnableSubmit';
        $flowSlugs = [
            'b2b-consumer-asset-bid-5',
            'b2b-consumer-personal-bid-5',
            'b2b-commercial-individual-funding-5',
            'b2b-commercial-individual-asset-5',
            'b2b-commercial-funding-5',
            'b2b-commercial-asset-5',
            'b2b-consumer-personal-5',
            'b2b-consumer-asset-5',

        ];

        try {
            /** @psalm-suppress NoInterfaceProperties */
            $tenantId = tenant()->id;
            Log::info('FLX8387BidUpdatesSeeder - tenant', [$tenantId]);
        } catch (\Exception $e) {
            $msg = 'failed: tenant not found';
            Log::info("FLX8387BidUpdatesSeeder - ...$msg");
            Console::log($msg);

            return;
        }

        $newMethodType = MethodType::where('name', $newMethodTypeName)->first();

        if (! $newMethodType) {
            $msg = "failed: method '$newMethodTypeName' not found";
            Log::info("FLX8387BidUpdatesSeeder - ...$msg");
            Console::log($msg);

            return;
        } else {
            Log::info('FLX8387BidUpdatesSeeder - newMethodType', $newMethodType->toArray());

            foreach ($flowSlugs as $flowSlug) {
                $flow = Flow::where('slug', $flowSlug)->first();

                if (! $flow) {
                    $msg = "warning: flow '$flowSlug' not found";
                    Log::info("FLX8387BidUpdatesSeeder - ...$msg");
                } else {
                    Log::info('FLX8387BidUpdatesSeeder - updating flow', [$flowSlug, $flow->id]);

                    $method = $flow->steps()->where('name', 'Submit')->first()
                    ->states()->first()
                    ->methods()->with('methodType')->first();

                    Log::info('FLX8387BidUpdatesSeeder - method (before)', $method->toArray());

                    $newMethodType->methods()->save($method);

                    Log::info('FLX8387BidUpdatesSeeder - method (after )', $method->toArray());

                    Log::info('FLX8387BidUpdatesSeeder - running flow:config');

                    Artisan::call('flow:config', [
                        '--tenants' => $tenantId,
                        '--id' => $flow->id,
                    ]);
                }
            }

            Log::info('FLX8387BidUpdatesSeeder - ...done!');

            Console::log('Done! See logs for details.');
        }
    }
}
