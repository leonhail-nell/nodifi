<?php

use Illuminate\Database\Seeder;

use Database\Seeds\Flex\V1\Flows\Flex1Test1\Seeder as Flex1Test1Seeder;
use Database\Seeds\Flex\V1\Flows\Flex1Test2\Seeder as Flex1Test2Seeder;

class TestFieldsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('fields')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        DB::table('fields')->insert([
            ['record_type' => 'assets', 'name' => 'being_sold_traded', 'label' => 'Being Sold Traded'],
            ['record_type' => 'assets', 'name' => 'address_id', 'label' => 'Address Id'],
            ['record_type' => 'assets', 'name' => 'covered_by_insurance', 'label' => 'Covered By Insurance'],
            ['record_type' => 'assets', 'name' => 'description_other', 'label' => 'Description Other'],
            ['record_type' => 'assets', 'name' => 'financial_institution', 'label' => 'Financial Institution'],
            ['record_type' => 'assets', 'name' => 'make', 'label' => 'Make'],
            ['record_type' => 'assets', 'name' => 'model', 'label' => 'Model'],
            ['record_type' => 'assets', 'name' => 'year_of_manufacture', 'label' => 'Year Of Manufacture'],
            ['record_type' => 'assets', 'name' => 'other_institution', 'label' => 'Other Institution']
        ]);
        
        $this->call([
            Flex1Test1Seeder::class,
            Flex1Test2Seeder::class,
        ]);
    }
}
