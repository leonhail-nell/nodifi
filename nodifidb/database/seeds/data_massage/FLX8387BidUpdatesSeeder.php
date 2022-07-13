<?php

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Database\Seeder;
use App\Http\Helpers\Console;
use App\Models\Flex\Flow;
use App\Models\Flex\MethodType;

/**
 * https://app.clickup.com/t/36609304/FLX-8387
 *
 * php artisan tenant:seed --class=FLX8387BidUpdatesSeeder --tenants=your-tenant-id
 * 
 * Description:
 * Updates methodTypes to $newMethodType for the state methods, on selected steps on selected $flows (careful, it will do all states, regardless of their existing method)
 * 
 */
class FLX8387BidUpdatesSeeder extends Seeder
{
    public function run()
    {

        Console::log('Running FLX8387BidUpdatesSeeder...');
        
        Log::info('FLX8387BidUpdatesSeeder - run...');

        $newMethodTypeName = "doesNotHaveHybridOptionsAndAllPreviousStepsAreValid";
        $flows = [
            'b2b-consumer-asset-bid-5',
            'b2b-consumer-personal-bid-5',
            'b2b-commercial-individual-funding-5',
            'b2b-commercial-individual-asset-5',
            'b2b-commercial-funding-5',
            'b2b-commercial-asset-5',
            'b2b-consumer-personal-5',
            'b2b-consumer-asset-5'

        ];

        $newMethodType = MethodType::where('name', $newMethodTypeName)->first();

        if (!$newMethodType) {

            Log::info("FLX8387BidUpdatesSeeder - ...failed: method '$newMethodTypeName' not found");
            Console::log("Failed: method '$newMethodTypeName' not found");
            return;

        } else {

            Log::info('FLX8387BidUpdatesSeeder - newMethodType', $newMethodType->toArray());

            foreach ($flows as $flow) {

                Log::info('FLX8387BidUpdatesSeeder - updating flow', [$flow]);

                $method = Flow::where('slug', $flow)->first()
                ->steps()->where('name', 'Submit')->first()
                ->states()->first()
                ->methods()->with('methodType')->first();
                
                Log::info('FLX8387BidUpdatesSeeder - method (before)', $method->toArray());

                $newMethodType->methods()->save($method);

                Log::info('FLX8387BidUpdatesSeeder - method (after )', $method->toArray());

            }

            Log::info('FLX8387BidUpdatesSeeder - ...done!');

            Console::log('Done! See logs for details.');

        }
    }

}
