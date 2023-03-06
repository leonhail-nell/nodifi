<?php

namespace Database\Seeders;

use App\Models\Application\Assister;
use Illuminate\Database\Seeder;

class AssistersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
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
                'name' => 'Nodifi Referral Hub',
                'slug' => 'nodifi-referral-hub',
            ],
            [
                'name' => 'Nectar Referral Hub',
                'slug' => 'nectar-referral-hub',
            ],
        ];
    }
}
