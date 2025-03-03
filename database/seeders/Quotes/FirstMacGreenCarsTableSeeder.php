<?php

namespace Database\Seeders\Quotes;

use Flynsarmy\CsvSeeder\CsvSeeder;
use Illuminate\Support\Facades\DB;

class FirstMacGreenCarsTableSeeder extends CsvSeeder
{
    public function __construct()
    {
        $this->table = 'firstmac_green_car';
        $this->csv_delimiter = ',';
        $this->filename = base_path('database/seeders/Quotes/csv/FirstMacGreenCars.csv');
    }

    public function run()
    {
        // Recommended when importing larger CSVs
        DB::disableQueryLog();

        // truncate table first to avoid duplicates
        DB::connection('quotes')->table($this->table)->truncate();

        parent::run();
    }
}
