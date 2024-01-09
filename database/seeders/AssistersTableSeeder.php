<?php

namespace Database\Seeders;

use App\Models\Application\Assister;
use Illuminate\Database\Seeder;

class AssistersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->data() as $record) {
            Assister::updateOrCreate(
                ['slug' => $record['slug']],
                $record
            );
        }
    }

    private function data()
    {
        return [
            [
                'id' => 1,
                'name' => 'Nodifi Referral Hub',
                'slug' => 'nodifi-referral-hub',
            ],
            [
                'id' => 2,
                'name' => 'Nectar Referral Hub',
                'slug' => 'nectar-referral-hub',
            ],
        ];
    }
}
