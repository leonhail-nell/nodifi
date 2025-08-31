<?php

declare(strict_types=1);

use Database\Seeders\Quotes\DynamoneyBaseRateTableSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::rename('grow_base_rates', 'dynamoney_base_rates');

        Artisan::call('db:seed', [
            '--class' => DynamoneyBaseRateTableSeeder::class,
            '--force' => true,
        ]);
    }
};
