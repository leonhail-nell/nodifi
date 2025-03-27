<?php

namespace Database\Seeders\Lenders;

use App\Enums\LenderFeature;
use App\Models\Application\Address;
use App\Models\Application\Lender;
use Illuminate\Database\Seeder;

class LenderSeeder extends Seeder
{
    public function run(): void
    {
        foreach (LendersBaseData::DATA as $data) {
            $lender = Lender::updateOrCreate([
                'slug' => $data['slug'],
            ], collect(array_filter($data))
                ->except('address')
                ->merge([
                    // Feature flags are passed as an array of enum members, but we need
                    // to store that as the calculated bitmask; reduce the array here.
                    'features' => array_reduce(
                        $data['features'] ?? [],
                        fn (int $carry, LenderFeature $flag) => $carry | $flag->value,
                        0,
                    ),
                ])
                ->toArray()
            );

            if (isset($data['address'])) {
                $address = tap(tap($lender->address ?: Address::make())
                    ->fill($data['address']))
                    ->save();

                $lender->address()->associate($address);
                $lender->save();
            }
        }
    }
}
