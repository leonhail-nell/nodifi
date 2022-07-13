<?php

use Illuminate\Database\Seeder;
use App\Models\Application\Assister;

class AssitersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $records = $this->data();

        foreach ($records as $record) {
            Assister::firstOrCreate($record);
        }
    }
    
    private function data()
    {
        return [
            [
                'name'  => 'Nodifi Referral Hub',
                'slug'  => 'nodifi-referral-hub',
            ]
        ];
    }
}
