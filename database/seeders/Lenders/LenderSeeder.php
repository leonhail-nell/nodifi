<?php

namespace Database\Seeders\Lenders;

use App\Models\Application\Lender;
use Illuminate\Database\Seeder;

class LenderSeeder extends Seeder
{
    public function run(): void
    {
        foreach (LendersBaseData::DATA as $data) {
            Lender::updateOrCreate([
                'slug' => $data['slug'],
            ], $data);
        }
    }
}
