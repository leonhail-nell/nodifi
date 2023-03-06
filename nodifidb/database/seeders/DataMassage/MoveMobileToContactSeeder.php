<?php

namespace Database\Seeders\DataMassage;

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Database\Seeder;

// FLEX1-5665
class MoveMobileToContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $incomes = Resources::getClass('incomes')::whereNotNull('contact_person_direct_mobile')->get();

        foreach ($incomes as $income) {
            $income->employment_contact_phone = $income->contact_person_direct_mobile;
            $income->save();
        }
    }
}
